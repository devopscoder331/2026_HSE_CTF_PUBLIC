from flask import Flask, render_template, request, redirect, url_for, session, jsonify
from models import db, User, Chat, Message
from werkzeug.security import generate_password_hash, check_password_hash
from functools import wraps
import os

app = Flask(__name__)
app.secret_key = os.environ.get('SECRET_KEY', 'ctf_secret_key_dark_market_2025')

# HttpOnly cookie configuration (параметризовано через env)
httponly_cookie = os.environ.get('HTTPONLY_COOKIE', 'false').lower() in ('true', '1', 'yes')
app.config['SESSION_COOKIE_HTTPONLY'] = httponly_cookie

# Database configuration
app.config['SQLALCHEMY_DATABASE_URI'] = os.environ.get(
    'DATABASE_URL',
    'postgresql://ctf_user:ctf_password@database:5432/dark_market'
)
app.config['SQLALCHEMY_TRACK_MODIFICATIONS'] = False

db.init_app(app)

# Decorator для проверки авторизации
def login_required(f):
    @wraps(f)
    def decorated_function(*args, **kwargs):
        if 'user_id' not in session:
            return redirect(url_for('login'))
        
        # Проверяем что пользователь существует в БД
        user = User.query.get(session['user_id'])
        if user is None:
            session.clear()  # Очищаем невалидную сессию
            return redirect(url_for('login'))
        
        return f(*args, **kwargs)
    return decorated_function


@app.route('/')
def index():
    if 'user_id' in session:
        return redirect(url_for('marketplace'))
    return redirect(url_for('login'))


@app.route('/register', methods=['GET', 'POST'])
def register():
    if request.method == 'POST':
        username = request.form.get('username')
        password = request.form.get('password')

        if not username or not password:
            return render_template('register.html', error='Username and password are required')
        
        # Проверка существования пользователя
        if User.query.filter_by(username=username).first():
            return render_template('register.html', error='Username already exists')
        
        # Создание нового пользователя
        new_user = User(
            username=username,
            password_hash=generate_password_hash(password),
            reputation=0,
            notes=''
        )
        
        db.session.add(new_user)
        db.session.commit()
        
        session['user_id'] = new_user.id
        session['username'] = new_user.username
        
        return redirect(url_for('marketplace'))
    
    return render_template('register.html')


@app.route('/login', methods=['GET', 'POST'])
def login():
    if request.method == 'POST':
        username = request.form.get('username')
        password = request.form.get('password')
        
        user = User.query.filter_by(username=username).first()
        
        if user and check_password_hash(user.password_hash, password):
            session['user_id'] = user.id
            session['username'] = user.username
            return redirect(url_for('marketplace'))
        
        return render_template('login.html', error='Invalid credentials')
    
    return render_template('login.html')


@app.route('/logout')
def logout():
    session.clear()
    return redirect(url_for('login'))


@app.route('/marketplace')
@login_required
def marketplace():
    return render_template('marketplace.html')


@app.route('/profile/<int:user_id>')
@login_required
def profile(user_id):
    user = User.query.get_or_404(user_id)
    current_user_id = session.get('user_id')
    
    # Показываем приватные заметки только владельцу профиля
    show_notes = (current_user_id == user_id)
    
    return render_template('profile.html', user=user, show_notes=show_notes)


@app.route('/messages')
@login_required
def messages_list():
    current_user_id = session.get('user_id')
    
    # Получаем чаты текущего пользователя
    chats = Chat.query.filter(
        (Chat.user1_id == current_user_id) | (Chat.user2_id == current_user_id)
    ).all()
    
    return render_template('messages_list.html', chats=chats)


@app.route('/messages/chat/<int:chat_id>')
@login_required
def chat_view(chat_id):
    chat = Chat.query.get_or_404(chat_id)
    
    # Получаем сообщения
    messages = Message.query.filter_by(chat_id=chat_id).order_by(Message.timestamp.asc()).all()
    
    current_user_id = session.get('user_id')
    
    return render_template('chat.html', chat=chat, messages=messages, current_user_id=current_user_id)


@app.route('/messages/chat/<int:chat_id>/send', methods=['POST'])
@login_required
def send_message(chat_id):
    chat = Chat.query.get_or_404(chat_id)
    
    content = request.form.get('content')
    current_user_id = session.get('user_id')
    
    sender_id = request.form.get('sender_id', type=int)
    if sender_id is None:
        sender_id = current_user_id
    
    sender = User.query.get(sender_id)
    if not sender:
        return "Invalid sender_id", 400
    
    if sender_id != chat.user1_id and sender_id != chat.user2_id:
        return "Error: You can only send messages as a participant of this chat. Try using sender_id parameter.", 403
    
    new_message = Message(
        chat_id=chat_id,
        sender_id=sender_id,
        content=content
    )
    
    db.session.add(new_message)
    db.session.commit()
    
    return redirect(url_for('chat_view', chat_id=chat_id))


@app.route('/messages/create', methods=['GET', 'POST'])
@login_required
def create_chat():
    if request.method == 'POST':
        recipient_username = request.form.get('recipient')
        current_user_id = session.get('user_id')
        current_user = User.query.get(current_user_id)
        
        # Дополнительная проверка (на случай race condition)
        if not current_user:
            session.clear()
            return redirect(url_for('login'))
        
        recipient = User.query.filter_by(username=recipient_username).first()
        
        if not recipient:
            return render_template('create_chat.html', error='User not found')
        
        if recipient.id == current_user_id:
            return render_template('create_chat.html', error='Cannot chat with yourself')
        
        # Проверка репутации
        rep_diff = abs(current_user.reputation - recipient.reputation)
        
        # Если инициатор с меньшей репутацией, разница не должна превышать 2
        if current_user.reputation < recipient.reputation and rep_diff > 2:
            return render_template('create_chat.html', 
                error=f'Reputation difference too high. You need at least {recipient.reputation - 2} reputation to contact this user.')
        
        # Проверяем, не существует ли уже чат
        existing_chat = Chat.query.filter(
            ((Chat.user1_id == current_user_id) & (Chat.user2_id == recipient.id)) |
            ((Chat.user1_id == recipient.id) & (Chat.user2_id == current_user_id))
        ).first()
        
        if existing_chat:
            return redirect(url_for('chat_view', chat_id=existing_chat.id))
        
        # Создаем новый чат
        new_chat = Chat(user1_id=current_user_id, user2_id=recipient.id)
        db.session.add(new_chat)
        db.session.commit()
        
        return redirect(url_for('chat_view', chat_id=new_chat.id))
    
    # Получаем список пользователей
    users = User.query.filter(User.id != session.get('user_id')).all()
    return render_template('create_chat.html', users=users)


if __name__ == '__main__':
    with app.app_context():
        db.create_all()
    app.run(host='0.0.0.0', port=5000, debug=False)


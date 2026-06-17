from app import app, db
from models import User, Chat, Message
from werkzeug.security import generate_password_hash
from datetime import datetime, timedelta
import os

def init_database():
    with app.app_context():
        # Проверяем, существуют ли таблицы через инспектор
        from sqlalchemy import inspect
        inspector = inspect(db.engine)
        tables = inspector.get_table_names()
        
        # Если таблица users существует и в ней есть данные - не пересоздаем
        if 'users' in tables:
            try:
                user_count = db.session.query(User).count()
                if user_count > 0:
                    print(f"Database already initialized with {user_count} users, skipping...")
                    return
            except Exception:
                # Если ошибка при подсчете - пересоздаем
                db.session.rollback()
        
        print("Initializing database...")
        # Удаляем все таблицы и создаем заново
        db.drop_all()
        db.create_all()
        
        print("Creating users...")
        
        ctf_flag = os.environ.get("FLAG", "CTF{REDACTED}")
        blackcrash_notes = (
            f"FLAG: {ctf_flag}\n\n"
            "Personal contacts:\n"
            "- Bitcoin wallet: 1A1zP1eP5QGefi2DMPTfTL5SLmv7DivfNa\n"
            "- Encrypted drive password: H4ck3r2025"
        )

        # Создаем 10 пользователей
        users_data = [
            {"username": "DarkWeb_Admin", "reputation": 10, "password": "admin123", 
             "notes": "Server maintenance scheduled for next week."},
            
            {"username": "BlackCrash", "reputation": 9, "password": "blackcrash", 
             "notes": blackcrash_notes},
            
            {"username": "CipherQueen", "reputation": 8, "password": "cipher456", 
             "notes": "Need to update encryption algorithms."},
            
            {"username": "ShinyHunter", "reputation": 7, "password": "shiny789", 
             "notes": "Working on new database dumps."},
            
            {"username": "PhantomExec", "reputation": 6, "password": "phantom321", 
             "notes": "Testing new exploits on staging environment."},
            
            {"username": "ByteBandit", "reputation": 5, "password": "byte654", 
             "notes": "Preparing phishing campaign templates."},
            
            {"username": "ShadowBroker", "reputation": 4, "password": "shadow987", 
             "notes": "Client meeting next Tuesday."},
            
            {"username": "CryptoGhost", "reputation": 3, "password": "crypto135", 
             "notes": "Anonymous trading platform under development."},
            
            {"username": "N00bMaster", "reputation": 2, "password": "n00b246", 
             "notes": "Learning advanced penetration techniques."},
            
            {"username": "ScriptKiddie", "reputation": 1, "password": "script369", 
             "notes": "Just started my hacking journey!"}
        ]
        
        users = []
        for user_data in users_data:
            user = User(
                username=user_data["username"],
                password_hash=generate_password_hash(user_data["password"]),
                reputation=user_data["reputation"],
                notes=user_data["notes"]
            )
            users.append(user)
            db.session.add(user)
        
        db.session.commit()
        print(f"Created {len(users)} users")
        
        # Создаем чаты
        print("Creating chats...")
        
        chats_data = [
            (0, 2),  # DarkWeb_Admin <-> CipherQueen
            (0, 1),  # DarkWeb_Admin <-> BlackCrash (chat_id=2)
            (1, 3),  # BlackCrash <-> ShinyHunter (chat_id=3) - ЦЕЛЕВОЙ ЧАТ
            (1, 4),  # BlackCrash <-> PhantomExec (chat_id=4)
            (2, 3),  # CipherQueen <-> ShinyHunter
            (4, 5),  # PhantomExec <-> ByteBandit
            (5, 6),  # ByteBandit <-> ShadowBroker
            (6, 7),  # ShadowBroker <-> CryptoGhost
            (7, 8),  # CryptoGhost <-> N00bMaster
            (8, 9),  # N00bMaster <-> ScriptKiddie
        ]
        
        chats = []
        for user1_idx, user2_idx in chats_data:
            chat = Chat(
                user1_id=users[user1_idx].id,
                user2_id=users[user2_idx].id
            )
            chats.append(chat)
            db.session.add(chat)
        
        db.session.commit()
        print(f"Created {len(chats)} chats")
        
        # Создаем сообщения
        print("Creating messages...")
        
        base_time = datetime.now() - timedelta(days=7)
        
        # Сообщения для chat_id=1 (DarkWeb_Admin <-> CipherQueen)
        messages_chat1 = [
            (users[0].id, chats[0].id, "Working on new server infrastructure", base_time + timedelta(hours=1)),
            (users[2].id, chats[0].id, "Great! Need more secure encryption", base_time + timedelta(hours=2)),
        ]
        
        # Сообщения для chat_id=2 (DarkWeb_Admin <-> BlackCrash)
        messages_chat2 = [
            (users[1].id, chats[1].id, "Got access to government network", base_time + timedelta(days=1)),
            (users[0].id, chats[1].id, "Excellent work! How much data?", base_time + timedelta(days=1, hours=1)),
            (users[1].id, chats[1].id, "Around 500GB. Mostly classified docs", base_time + timedelta(days=1, hours=2)),
        ]
        
        # Сообщения для chat_id=3 (BlackCrash <-> ShinyHunter) - ЦЕЛЕВОЙ ЧАТ
        messages_chat3 = [
            (users[1].id, chats[2].id, "Got new access to financial database", base_time + timedelta(days=2)),
            (users[3].id, chats[2].id, "Interested! Send me samples first", base_time + timedelta(days=2, hours=1)),
            (users[1].id, chats[2].id, "Check your encrypted channel. 10M records with full CC info", base_time + timedelta(days=2, hours=3)),
            (users[3].id, chats[2].id, "Quality looks good. What's the price?", base_time + timedelta(days=2, hours=5)),
            (users[1].id, chats[2].id, "25 BTC for full dump. Payment via usual channels", base_time + timedelta(days=3)),
            (users[3].id, chats[2].id, "Deal. Setting up escrow now", base_time + timedelta(days=3, hours=2)),
        ]
        
        # Сообщения для chat_id=4 (BlackCrash <-> PhantomExec)
        messages_chat4 = [
            (users[4].id, chats[3].id, "Found critical RCE in popular CMS", base_time + timedelta(days=4)),
            (users[1].id, chats[3].id, "Which one? Is it 0-day?", base_time + timedelta(days=4, hours=1)),
            (users[4].id, chats[3].id, "WordPress plugin, yes unpatched. Want to buy?", base_time + timedelta(days=4, hours=2)),
        ]
        
        # Сообщения для остальных чатов (короткие)
        other_messages = [
            (users[2].id, chats[4].id, "Need help with crypto implementation", base_time + timedelta(days=5)),
            (users[3].id, chats[4].id, "Sure, what algorithm?", base_time + timedelta(days=5, hours=1)),
            
            (users[4].id, chats[5].id, "Got RDP access pack ready", base_time + timedelta(days=5, hours=5)),
            (users[5].id, chats[5].id, "Locations?", base_time + timedelta(days=5, hours=6)),
            
            (users[5].id, chats[6].id, "Phishing templates updated", base_time + timedelta(days=6)),
            (users[6].id, chats[6].id, "Thanks! Testing now", base_time + timedelta(days=6, hours=1)),
            
            (users[6].id, chats[7].id, "Need anonymous payment solution", base_time + timedelta(days=6, hours=3)),
            (users[7].id, chats[7].id, "Monero or BTC?", base_time + timedelta(days=6, hours=4)),
            
            (users[8].id, chats[8].id, "Learning SQL injection", base_time + timedelta(days=6, hours=6)),
            (users[7].id, chats[8].id, "Check OWASP Top 10", base_time + timedelta(days=6, hours=7)),
            
            (users[8].id, chats[9].id, "Found any good tutorials?", base_time + timedelta(days=6, hours=9)),
            (users[9].id, chats[9].id, "Yeah, HackTheBox is great!", base_time + timedelta(days=6, hours=10)),
        ]
        
        all_messages = messages_chat1 + messages_chat2 + messages_chat3 + messages_chat4 + other_messages
        
        for sender_id, chat_id, content, timestamp in all_messages:
            message = Message(
                chat_id=chat_id,
                sender_id=sender_id,
                content=content,
                timestamp=timestamp
            )
            db.session.add(message)
        
        db.session.commit()
        print(f"Created {len(all_messages)} messages")
        
        print("\n" + "="*60)
        print("Database initialized successfully!")
        print(f"Users: {len(users)}, Chats: {len(chats)}, Messages: {len(all_messages)}")
        print("="*60)
        
        # Подробные логи только в режиме отладки
        if os.environ.get('DEBUG_MODE', '').lower() in ('true', '1', 'yes'):
            print("\n[DEBUG MODE] Created users:")
            for user in users:
                password = [u['password'] for u in users_data if u['username'] == user.username][0]
                print(f"  - {user.username} (Rep: {user.reputation}) | Password: {password}")
            
            print("\n[DEBUG MODE] Important chats:")
            print(f"  - Chat #2: DarkWeb_Admin <-> BlackCrash")
            print(f"  - Chat #3: BlackCrash <-> ShinyHunter (TARGET)")
            print(f"  - Chat #4: BlackCrash <-> PhantomExec")
            
            print("\n[DEBUG MODE] ⚠️  BlackCrash has the FLAG in his private notes!")
            print("="*60)

if __name__ == '__main__':
    init_database()


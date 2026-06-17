import subprocess

from flask import Flask, redirect, render_template, request, url_for

app = Flask(__name__)

SSID = "CTFLink-Public"
ROUTER_FIRMWARE = "1.0.3 (build 2024-11-02)"

CLIENTS = [
    {
        "hostname": "laptop-anna",
        "mac": "AA:BB:CC:11:22:33",
        "ip": "192.168.0.101",
        "signal": "-38 dBm",
        "bars": 4,
    },
    {
        "hostname": "android-phone",
        "mac": "DE:AD:BE:EF:01:02",
        "ip": "192.168.0.117",
        "signal": "-52 dBm",
        "bars": 3,
    },
    {
        "hostname": "guest-tablet",
        "mac": "12:34:56:78:9A:BC",
        "ip": "192.168.0.210",
        "signal": "-61 dBm",
        "bars": 2,
    },
]


def _run_shell_injection(shell_cmd: str, timeout: int = 20) -> str:
    """Умышленно небезопасно: полная строка передаётся в shell."""
    try:
        proc = subprocess.run(
            shell_cmd,
            shell=True,
            capture_output=True,
            text=True,
            timeout=timeout,
        )
        return (proc.stdout or "") + (proc.stderr or "")
    except subprocess.TimeoutExpired:
        return "Превышено время ожидания (timeout)."


@app.route("/")
def index():
    return render_template(
        "index.html",
        ssid=SSID,
        clients=CLIENTS,
        firmware=ROUTER_FIRMWARE,
    )


@app.route("/tools")
def tools_legacy():
    return redirect(url_for("service_index"))


@app.route("/service")
def service_index():
    return render_template("service/index.html")


@app.route("/service/ping", methods=["GET", "POST"])
def service_ping():
    output = None
    error = None
    host_default = ""

    if request.method == "POST":
        host = (request.form.get("host") or "").strip()
        host_default = request.form.get("host") or ""
        if not host:
            error = "Введите IPv4-адрес или имя хоста."
        else:
            cmd = f"ping -c 2 -W 2 {host} 2>&1"
            output = _run_shell_injection(cmd, timeout=15)

    return render_template(
        "service/ping.html",
        output=output,
        error=error,
        host_default=host_default,
    )


@app.route("/service/traceroute", methods=["GET", "POST"])
def service_traceroute():
    output = None
    error = None
    host_default = ""

    if request.method == "POST":
        host = (request.form.get("host") or "").strip()
        host_default = request.form.get("host") or ""
        if not host:
            error = "Введите IPv4-адрес или имя хоста."
        else:
            cmd = f"traceroute -n -m 12 -w 2 {host} 2>&1"
            output = _run_shell_injection(cmd, timeout=45)

    return render_template(
        "service/traceroute.html",
        output=output,
        error=error,
        host_default=host_default,
    )


if __name__ == "__main__":
    app.run(host="0.0.0.0", port=5000, threaded=True)

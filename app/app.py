import sqlite3

from flask import Flask, request
from markupsafe import escape

app = Flask(__name__)


def conectar():
    return sqlite3.connect("catalogo.db")


@app.route("/search")
def search():
    # VULNERAVEL: SQL injection (entrada concatenada na query)
    q = request.args.get("q", "")
    conn = conectar()
    rows = conn.execute(
        "SELECT id, nome FROM produtos WHERE nome = '" + q + "'"
    ).fetchall()
    return str(rows)


@app.route("/hello")
def hello():
    # VULNERAVEL: XSS refletido (entrada devolvida sem escape)
    nome = request.args.get("nome", "")
    return "<h1>Ola, " + str(escape(nome)) + "</h1>"


if __name__ == "__main__":
    app.run()

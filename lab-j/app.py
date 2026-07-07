from flask import Flask, render_template, request, redirect, url_for, g
import sqlite3

app = Flask(__name__)
DATABASE = 'data.db'

def get_db():
    db = getattr(g, '_database', None)
    if db is None:
        db = g._database = sqlite3.connect(DATABASE)
        db.row_factory = sqlite3.Row
    return db

@app.teardown_appcontext
def close_connection(exception):
    db = getattr(g, '_database', None)
    if db is not None:
        db.close()

@app.route('/')
def index():
    cur = get_db().execute('SELECT * FROM book')
    books = cur.fetchall()
    return render_template('index.html', books=books)

@app.route('/book/<int:id>')
def view(id):
    cur = get_db().execute('SELECT * FROM book WHERE id = ?', (id,))
    book = cur.fetchone()
    if book is None:
        return "Book not found", 404
    return render_template('view.html', book=book)

@app.route('/create', methods=('GET', 'POST'))
def create():
    if request.method == 'POST':
        title = request.form['title']
        author = request.form['author']
        year_published = request.form['year_published']

        db = get_db()
        db.execute(
            'INSERT INTO book (title, author, year_published) VALUES (?, ?, ?)',
            (title, author, year_published)
        )
        db.commit()
        return redirect(url_for('index'))

    return render_template('create.html')

@app.route('/<int:id>/edit', methods=('GET', 'POST'))
def edit(id):
    db = get_db()
    cur = db.execute('SELECT * FROM book WHERE id = ?', (id,))
    book = cur.fetchone()

    if request.method == 'POST':
        title = request.form['title']
        author = request.form['author']
        year_published = request.form['year_published']

        db.execute(
            'UPDATE book SET title = ?, author = ?, year_published = ? WHERE id = ?',
            (title, author, year_published, id)
        )
        db.commit()
        return redirect(url_for('index'))

    return render_template('edit.html', book=book)

@app.route('/<int:id>/delete', methods=('POST',))
def delete(id):
    db = get_db()
    db.execute('DELETE FROM book WHERE id = ?', (id,))
    db.commit()
    return redirect(url_for('index'))

if __name__ == '__main__':
    app.run(debug=True, port=57932)
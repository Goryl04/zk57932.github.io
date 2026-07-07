var express = require('express');
var router = express.Router();
const { DatabaseSync } = require('node:sqlite');
const path = require('node:path');
const dbPath = path.resolve(__dirname, '..', 'data.db');
const db = new DatabaseSync(dbPath);

db.exec(`
    CREATE TABLE IF NOT EXISTS book (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        author TEXT NOT NULL,
        year_published INTEGER NOT NULL
    )
`);

router.get('/', (req, res, next) => {
    const books = db.prepare('SELECT * FROM book').all();
    res.render('books/index', { title: 'Books List', bodyClass: 'index', books: books });
});

router.get('/create', (req, res, next) => {
    res.render('books/create', { title: 'Create Book', bodyClass: 'edit' });
});

router.post('/create', (req, res, next) => {
    try {
        const { title, author, year_published } = req.body;
        const result = db
            .prepare('INSERT INTO book (title, author, year_published) VALUES (?, ?, ?)')
            .run(title, author, year_published);

        res.redirect('/books/' + result.lastInsertRowid);
    } catch (err) {
        next(err);
    }
});

router.get('/:id', (req, res, next) => {
    const book = db.prepare('SELECT * FROM book WHERE id = ?').get(req.params.id);
    if (!book) return next();
    res.render('books/show', { title: `Book: ${book.title}`, bodyClass: 'show', book: book });
});

router.get('/:id/edit', (req, res, next) => {
    const book = db.prepare('SELECT * FROM book WHERE id = ?').get(req.params.id);
    if (!book) return next();
    res.render('books/edit', { title: `Edit Book ${book.title}`, bodyClass: 'edit', book: book });
});

router.post('/:id/edit', (req, res, next) => {
    try {
        const { title, author, year_published } = req.body;
        db.prepare('UPDATE book SET title = ?, author = ?, year_published = ? WHERE id = ?')
            .run(title, author, year_published, req.params.id);

        res.redirect('/books/' + req.params.id);
    } catch (err) {
        next(err);
    }
});

router.post('/delete', (req, res, next) => {
    try {
        db.prepare('DELETE FROM book WHERE id = ?').run(req.body.id);
        res.redirect('/books');
    } catch (err) {
        next(err);
    }
});

module.exports = router;
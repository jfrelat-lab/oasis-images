<?php
// PHP's own built-in web server (php -S), answering in the page: the interpreter is PHP's own C source
// compiled to JavaScript by PRISM, run by MIRAGE with no Linux kernel and no server anywhere. Edit nothing here: this file is the image's.
$db = new PDO('sqlite::memory:');
$db->exec('CREATE TABLE visit (at TEXT, agent TEXT)');
$db->prepare('INSERT INTO visit VALUES (?, ?)')->execute([date('c'), $_SERVER['HTTP_USER_AGENT'] ?? '?']);
$name = trim($_GET['name'] ?? '');
?><!doctype html>
<html lang="en"><meta charset="utf-8"><title>PHP <?= PHP_VERSION ?> in the browser</title>
<style>body{font:15px/1.5 system-ui,sans-serif;max-width:46em;margin:2em auto;padding:0 1em}code{background:#eee;padding:0 .3em}</style>
<h1>Hello<?= $name !== '' ? ', ' . htmlspecialchars($name) : '' ?>, from PHP <?= PHP_VERSION ?></h1>
<form><label>Your name <input name="name" value="<?= htmlspecialchars($name) ?>"></label> <button>Send</button></form>
<p>This page was made by <code>php -S</code> on <code><?= htmlspecialchars(php_uname()) ?></code>, a machine of MIRAGE's:
PHP compiled from its C source to JavaScript by PRISM, Linux's system calls answered in JavaScript.</p>
<ul>
  <li>Request: <code><?= htmlspecialchars($_SERVER['REQUEST_METHOD'] . ' ' . $_SERVER['REQUEST_URI']) ?></code></li>
  <li>SQLite <?= $db->query('SELECT sqlite_version()')->fetchColumn() ?>: <?= $db->query('SELECT COUNT(*) FROM visit')->fetchColumn() ?> row written and read back</li>
  <li>sha256("abc") = <code><?= hash('sha256', 'abc') ?></code></li>
  <li><?= count(get_loaded_extensions()) ?> extensions: <?= htmlspecialchars(implode(', ', get_loaded_extensions())) ?></li>
</ul>

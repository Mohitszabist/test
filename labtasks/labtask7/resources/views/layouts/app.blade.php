<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Blog</title>
<style>
:root {
    --primary: #6366f1;
    --primary-hover: #4f46e5;
    --bg: #0f172a;
    --card-bg: #1e293b;
    --text: #f8fafc;
    --text-muted: #94a3b8;
    --border: #334155;
    --danger: #ef4444;
    --success: #22c55e;
}

* {
    box-sizing: border-box;
}

body {
    font-family: 'Inter', 'Segoe UI', sans-serif;
    background: linear-gradient(180deg, #7080c9ff, #6a80b3ff);
    color: var(--text);
    margin: 0;
    line-height: 1.7;
}

.container {
    max-width: 900px;
    margin: auto;
    padding: 24px;
}

/* Header */
header {
    background-color: rgba(30, 41, 59, 0.9);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--border);
    position: sticky;
    top: 0;
    z-index: 10;
}

header .container {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

h1, h2, h3 {
    font-weight: 600;
    letter-spacing: 0.3px;
}

a {
    color: var(--primary);
    text-decoration: none;
    transition: color 0.2s ease;
}

a:hover {
    color: var(--primary-hover);
}

/* Buttons */
.btn {
    background: linear-gradient(135deg, var(--primary), var(--primary-hover));
    color: #fff;
    padding: 10px 18px;
    border-radius: 10px;
    font-size: 14px;
    border: none;
    cursor: pointer;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.35);
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(99, 102, 241, 0.5);
}

.btn-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
}

.btn-danger:hover {
    box-shadow: 0 6px 18px rgba(239, 68, 68, 0.6);
}

/* Cards */
.card {
    background-color: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.35);
    transition: transform 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
}

/* Meta + badges */
.meta {
    font-size: 13px;
    color: var(--text-muted);
    margin-bottom: 8px;
}

.badge {
    background-color: rgba(99, 102, 241, 0.15);
    color: #c7d2fe;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12px;
    margin-right: 6px;
    display: inline-block;
}

/* Forms */
.form-group {
    margin-bottom: 18px;
}

label {
    font-size: 13px;
    margin-bottom: 6px;
    display: block;
    color: var(--text-muted);
}

input,
textarea,
select {
    width: 100%;
    padding: 12px 14px;
    border-radius: 10px;
    border: 1px solid var(--border);
    font-size: 14px;
    font-family: inherit;
    background-color: #020617;
    color: var(--text);
}

input::placeholder,
textarea::placeholder {
    color: #64748b;
}

input:focus,
textarea:focus,
select:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25);
}

/* Alerts */
.alert {
    background-color: rgba(34, 197, 94, 0.15);
    color: #4ade80;
    padding: 14px 18px;
    border-radius: 12px;
    margin-bottom: 24px;
    border: 1px solid rgba(34, 197, 94, 0.3);
}

/* Actions */
.actions {
    display: flex;
    gap: 10px;
    margin-top: 12px;
}

/* Checkbox grid */
.checkbox-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 10px;
}

.checkbox-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    background-color: #020617;
    padding: 10px 12px;
    border-radius: 10px;
    border: 1px solid var(--border);
}

.checkbox-item input {
    width: auto;
}
</style>

</head>
<body>
    <header>
        <div class="container">
            <h1><a href="{{ route('posts.index') }}" style="color: white;">Laravel Blog</a></h1>
            <a href="{{ route('posts.create') }}" class="btn">Create Post</a>
        </div>
    </header>

    <div class="container">
        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>

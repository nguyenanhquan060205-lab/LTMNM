<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 8 - Premium Design</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        :root {
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --bg-start: #f8fafc;
            --bg-end: #e2e8f0;
            --card-bg: rgba(255, 255, 255, 0.85);
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #cbd5e1;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--bg-start) 0%, var(--bg-end) 100%);
            color: var(--text-main);
            min-height: 100vh;
            padding: 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            background: var(--card-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.5);
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .navbar {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid rgba(0,0,0,0.05);
        }

        .navbar a {
            text-decoration: none;
            color: var(--primary);
            font-weight: 500;
            padding: 0.75rem 1.25rem;
            background: rgba(99, 102, 241, 0.1);
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .navbar a:hover, .navbar a.active {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        h2, h3 {
            color: var(--text-main);
            margin-bottom: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        
        h3 {
            margin-top: 2rem;
            font-size: 1.2rem;
            color: var(--primary);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 2rem;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            border: 1px solid var(--border-color);
        }

        th {
            background-color: var(--primary);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.05em;
            padding: 1.2rem 1rem;
            text-align: left;
        }

        td {
            padding: 1rem;
            background-color: white;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-main);
            transition: background-color 0.2s ease;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: #f8fafc;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            max-width: 500px;
            background: white;
            padding: 2rem;
            border-radius: 16px;
            border: 1px solid var(--border-color);
        }

        form div {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        label {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        input[type="text"], input[type="number"], select {
            padding: 0.75rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.2s ease;
            background-color: #f8fafc;
            color: var(--text-main);
        }

        input:focus, select:focus {
            outline: none;
            background-color: white;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
        }

        button {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 0.875rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
            margin-top: 1rem;
        }

        button:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
        }

        ul {
            list-style-type: none;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1rem;
        }

        ul li {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.03);
            border: 1px solid var(--border-color);
            font-weight: 500;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        ul li:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.05);
            border-color: var(--primary);
        }

        .alert {
            padding: 1rem;
            background-color: #dcfce7;
            color: #166534;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-weight: 500;
            border: 1px solid #bbf7d0;
        }
        
        /* Laravel Pagination override */
        nav[role="navigation"] {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
        }
        nav[role="navigation"] svg {
            width: 1.25rem;
        }
        nav[role="navigation"] a, nav[role="navigation"] span.cursor-default {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            background: white;
            border: 1px solid var(--border-color);
            color: var(--text-main);
            text-decoration: none;
            transition: all 0.2s;
            margin: 0 0.25rem;
        }
        nav[role="navigation"] span[aria-current="page"] span {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            padding: 0.5rem 1rem;
            border-radius: 8px;
        }
        .hidden.sm\:flex-1.sm\:flex.sm\:items-center.sm\:justify-between {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            align-items: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <a href="/lab8/products" class="{{ request()->is('lab8/products*') ? 'active' : '' }}">Sản phẩm</a>
            <a href="/lab8/students" class="{{ request()->is('lab8/students*') ? 'active' : '' }}">Sinh viên</a>
            <a href="/lab8/advanced" class="{{ request()->is('lab8/advanced*') ? 'active' : '' }}">Nâng cao</a>
        </div>
        
        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
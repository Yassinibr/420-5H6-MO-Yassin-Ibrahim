<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre') – Biovie Coiffure & Soins</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 900px; margin: 0 auto; padding: 0 16px 40px; color: #222; }
        .menu { display: flex; gap: 16px; align-items: center; padding: 16px 0; border-bottom: 1px solid #ddd; margin-bottom: 24px; }
        .menu strong { margin-right: auto; }
        a { color: #7a3e65; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid #eee; }
        .succes { background: #e7f6ea; border: 1px solid #9bd3a6; padding: 10px 14px; border-radius: 6px; }
        .erreurs { background: #fdecec; border: 1px solid #f1a9a9; padding: 10px 14px; border-radius: 6px; }
        .erreur { color: #b42318; font-size: 0.9em; }
        label { display: block; margin-top: 14px; font-weight: 600; }
        input, select { padding: 6px; min-width: 260px; }
        button { margin-top: 18px; padding: 8px 16px; cursor: pointer; }
        form > button { display: block; }
        .actions { display: flex; gap: 12px; align-items: center; margin-top: 20px; }
        .actions form { margin: 0; }
        .actions button { margin: 0; }
        .danger { background: #b42318; color: #fff; border: none; border-radius: 4px; }
        nav[role="navigation"] ul, .pagination { display: flex; gap: 6px; list-style: none; padding: 0; }
        .pagination li { padding: 4px 8px; border: 1px solid #ddd; border-radius: 4px; }
        .pagination .active { background: #7a3e65; color: #fff; }
    </style>
</head>
<body>
    <nav class="menu">
        <strong>Biovie Coiffure & Soins</strong>
        <a href="{{ route('rendez-vous.index') }}">Rendez-vous</a>
        <a href="{{ route('rendez-vous.create') }}">Réserver</a>
        <a href="{{ route('recits') }}">Récits</a>
    </nav>

    @if (session('succes'))
        <p class="succes">{{ session('succes') }}</p>
    @endif

    @yield('contenu')
</body>
</html>

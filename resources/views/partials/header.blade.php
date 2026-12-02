<header style="background:#333; color:#fff; padding:15px;">
    <div style="max-width:900px; margin:0 auto; display:flex; justify-content:space-between; align-items:center;">
        <div style="font-size:22px; font-weight:bold;">MyApp</div>
        <nav>
            <a href="{{ route('home') }}" style="color:#fff; margin-right:15px; text-decoration:none;">Главная</a>
            <a href="{{ route('posts.index') }}" style="color:#fff; margin-right:15px; text-decoration:none;">Посты</a>
            <a href="{{ route('categories.index') }}" style="color:#fff; margin-right:15px; text-decoration:none;">Категории</a>
            <a href="{{ route('moderation.index') }}" style="color:#fff; margin-right:15px; text-decoration:none;">Модерация</a>
            <a href="{{ route('form') }}" style="color:#fff; margin-right:15px; text-decoration:none;">Форма</a>
            <a href="{{ route('list') }}" style="color:#fff; text-decoration:none;">Список</a>
        </nav>
    </div>
</header>

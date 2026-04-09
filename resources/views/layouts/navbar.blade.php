<nav class="navbar">
        <div class="navbar-brand">
            <div class="nav-badge">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18V17l7 3.82L19 17v-3.82L12 17l-7-3.82z"/>
                </svg>
            </div>
            <div>
                <p class="nav-sub">Centro Sociocultural Lerchundi · Tánger</p>
                <p class="nav-title">Encuesta de Calidad Educativa</p>
            </div>
        </div>

        <div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

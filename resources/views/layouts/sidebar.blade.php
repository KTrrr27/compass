<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>AtlasBulletinBoard</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@200;600&display=swap" rel="stylesheet">
        <link href="{{ asset('css/style.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css" integrity="sha384-GJzZqFGwb1QTTN6wy59ffF1BuGJpLSa9DkKMp0DgiMDm4iYMj70gZWKYbI706tWS" crossorigin="anonymous">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300&family=Oswald:wght@200&display=swap" rel="stylesheet">
        <link href="https://use.fontawesome.com/releases/v5.6.1/css/all.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    </head>
    <body class="all_content">
        <div class="d-flex">
            <div class="sidebar pt-3">
                <a href="{{ route('top.show') }}" class=" d-block text-white side_btn  {{ Request::routeIs('top.show') ? 'side_active' : '' }} {{ Request::routeIs('') ? 'side_active' : '' }}">
                        <svg class="m-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 50 50" width="24" height="24" fill="#FFF">
                            <path d="M25 3L44 18v27H32V26H18v19H6V18z" />
                            <path d="M37 8h2v4l-2-1.5z" />
                            <path d="M20 28h10v17H20z" />
                        </svg><span class="side_text">マイページ</span>
                        </a>
                <a href="/logout" class=" d-block text-white side_btn"><svg class="m-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="24" height="24">
                            <image width="64" height="64" href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAEAAAABACAYAAACqaXHeAAAACXBIWXMAAAsTAAALEwEAmpwYAAABEUlEQVR4nO3QMQ7DMAxDUd7ca2/NIh0KdLHiRhZCRv8ApvWAIIqF7ChWA2RHsRogO4rVANlRrHIAuMcGmAf32ADz4B4bYB7cYwPMu8F/Xk8H2IvAoG3D6/95PR1gDwKD0gcv/icdgXoAuQjUBMhDoC5ADgK1Aa4jUB/gGgI9AP5HoA/Afwi8CMD7tYZAP4A1BHoCnEegL8BRjGAOMJ4MEB9vDHDu+KPoJQRR+fij6DUUV3q8GcDYMojiSo83ARhbB1Fc6fHiAKNkEMWVHi8KMEoHUVzp8WIAo3rw05bR9f+M6sFv24bP/2dUD/4E9xgE99gA8+AeG2Ae3GMDzIN7FKsBsqNYDZAdxWqA7ChWA2CtN+urmEienVMcAAAAAElFTkSuQmCC" />
                        </svg><span class="side_text">ログアウト</span>
                        </a>
                <a href="{{ route('calendar.general.show',['user_id' => Auth::id()]) }}" class=" d-block text-white side_btn  {{ Request::routeIs('calendar.general.show') ? 'side_active' : '' }}"><svg class="m-1" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="#fff">
                            <path d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M17 10H7v2h10v-2zm2-7h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zm-5-5H7v2h7v-2z"></path>
                        </svg><span class="side_text">スクール予約</span>
                        </a>
                @if (in_array(Auth::user()->role, [1,2,3]))
                <a href="{{ route('calendar.admin.show',['user_id' => Auth::id()]) }}" class=" d-block text-white side_btn  {{ Request::routeIs('calendar.admin.show') ? 'side_active' : '' }}"><svg class="m-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                            <image width="24" height="24" href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAAAsTAAALEwEAmpwYAAAAnElEQVR4nN3VTQrCMBCG4aw9hLj1Jr2EK4WC3stTiYt4De0jxQhFpJWkFdoPAhky5J35yE8Ii5WkMFLefwCocJOv2O7RB2gTShUH2y1VWD4gZMqsANhhMwoAq4+4RoNrdy0LgDUuOKX4gEcCHIs78LKiSePcmde/OjCYgH2q2rfKiwEda+5vqyY5Rdgu5x7kAiZ/rqtCSOz9cGapJ3cfLWgIN2g/AAAAAElFTkSuQmCC" />
                        </svg><span class="side_text">スクール予約確認</span>
                        </a>
                <a href="{{ route('calendar.admin.setting',['user_id' => Auth::id()]) }}" class=" d-block text-white side_btn  {{ Request::routeIs('calendar.admin.setting') ? 'side_active' : '' }}"><svg class="m-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="24" height="24">
                            <image width="48" height="48" href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADAAAAAwCAYAAABXAvmHAAAACXBIWXMAAAsTAAALEwEAmpwYAAAB6UlEQVR4nO2aXU7CQBCAK/48+OarNxC8iwQR72KMGhOjIA/oGYwewgTCKcSoFzABCQqKJn5mzCINoS1tF7bFfskG0izT+cLsdmixrISYApwAr8BxiBgVoA+U9WY32cnlxMJ7iBifKkZfb3beJ15gyHeIOH/ozXAeBIBT4APz9IA9v8mnbPUZBVp+BZaIFt0wAl8m1gCwOjUBNacXKPj4GD0TAgfAM7AfQuAIaMrrzAWmDYnAPAkAawbGui6BKND99wItA+NFl0D8F7FlABKBIYnAfxVYURdRoRk7AQG4VC33oRVHgcAkAsHqfRe4BhrAmxoNdawgcyIpAGwDT3jzCOQiIwAsyj1R/HMut32iIBAk+QFFowKqbJyQLnQDSANtl3lZIwJqwbrVfN02t+4y78FxYU9ZQHYbN2q2uTWPuTsmBG40ClyZELgfU/NV4FaN8shCHxyvjvxKExomBDojSaR9fDYz8tlO3AQ2gwiERR6SVFxKqO2jhNqTllDK1ovrQGItq9jS20x3EQtASdNTGnmaeWGLW9AokLdmjbqQSWPmhJ8L2e+3akIi55JYW+02GY9WYstI8jYJ6SqDcmY0edtGUQqQfNGznZ4lQFbVsxcyx2zZOCGLURoz2RaBO/UnEhnyXo7lnRbsD9SvYXUj14IsAAAAAElFTkSuQmCC" />
                        </svg><span class="side_text">スクール枠登録</span>
                        </a>
                @endif
                <a href="{{ route('post.show') }}" class=" d-block text-white side_btn  {{ Request::routeIs('post.show') ? 'side_active' : '' }}"><svg class="m-1" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="#fff">
                            <path d="M0 0h24v24H0V0z" fill="none"></path>
                            <path d="M20 2H4c-1.1 0-1.99.9-1.99 2L2 22l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-3 12H7c-.55 0-1-.45-1-1s.45-1 1-1h10c.55 0 1 .45 1 1s-.45 1-1 1zm0-3H7c-.55 0-1-.45-1-1s.45-1 1-1h10c.55 0 1 .45 1 1s-.45 1-1 1zm0-3H7c-.55 0-1-.45-1-1s.45-1 1-1h10c.55 0 1 .45 1 1s-.45 1-1 1z"></path>
                        </svg><span class="side_text">掲示板</span>
                        </a>
                <a href="{{ route('user.show') }}" class=" d-block text-white side_btn  {{ Request::routeIs('user.show') ? 'side_active' : '' }}"><svg class="m-1" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 0 24 24" width="24px" fill="#fff">
                            <path d="M0 0h24v24H0V0z" fill="none"></path>
                            <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V18c0 .55.45 1 1 1h12c.55 0 1-.45 1-1v-1.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05.02.01.03.03.04.04 1.14.83 1.93 1.94 1.93 3.41V18c0 .35-.07.69-.18 1H22c.55 0 1-.45 1-1v-1.5c0-2.33-4.67-3.5-7-3.5z"></path>
                        </svg><span class="side_text">ユーザー検索</span>
                        </a>
            </div>
            <div class="main-container">
                {{ $slot }}
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
        <script src="{{ asset('js/bulletin.js') }}" rel="stylesheet"></script>
        <script src="{{ asset('js/user_search.js') }}" rel="stylesheet"></script>
        <script src="{{ asset('js/calendar.js') }}" rel="stylesheet"></script>
    </body>
</html>

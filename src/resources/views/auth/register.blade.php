<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Form</title>
  <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/register.css') }}" />
</head>

<body>
  <header>
    <img src="{{ asset('images/logo.svg') }}" alt="COACHTECH Logo">
  </header>

  <div class="container">
    <h1>会員登録</h1>
    <form class="form" action="/register" method="post">
    @csrf
      <div>
        <label for="name">名前</label>
        <input type="text" id="name" name="name">
        <div class="form__error">
        @error('name')
        {{ $message }}
        @enderror
        </div>
      </div>
      
      <div>
        <label for="email">メールアドレス</label>
        <input type="email" id="email" name="email">
        <div class="form__error">
        @error('email')
        {{ $message }}
        @enderror
        </div>
      </div>
      <div>
        <label for="password">パスワード</label>
        <input type="password" id="password" name="password">
        <div class="form__error">
        @error('password')
        {{ $message }}
        @enderror
        </div>
      </div>
      <div>
        <label for="password_confirmation">パスワード確認</label>
        <input type="password" id="password_confirmation" name="password_confirmation">
      </div>
      <button type="submit">登録する</button>
    </form>

    <div class="login-link">
    <a href="{{ route('login') }}">ログインはこちら</a>
    </div>
  </div>
</body>

</html>
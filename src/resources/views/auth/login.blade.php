<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Form</title>
  <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/login.css') }}" />
</head>

<body>
  <header>
    <img src="{{ asset('images/logo.svg') }}" alt="COACHTECH Logo">
  </header>

  <div class="container">
    <h1>ログイン</h1>
    <form class="form" action="/login" method="post">
    @csrf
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
      <button type="submit">ログインする</button>
    </form>

    <div class="login-link">
    <a href="{{ route('register') }}">会員登録はこちら</a>
    </div>
  </div>
</body>

</html>
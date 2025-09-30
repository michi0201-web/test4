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
    <nav>
      <a href="#">勤怠</a>
      <a href="#">勤怠一覧</a>
      <a href="#">申請</a>
      <form class="form" action="/logout" method="post">
      @csrf
      <button class="header-nav__button">ログアウト</button>
      </form>
    </nav>
  </header>

  <div class="container">
    <div class="status">勤務外</div>
    <div class="date" id="date"></div>
    <div class="time" id="time"></div>
    <button class="btn">出勤</button>
  </div>

  <script>
    function updateTime() {
      const now = new Date();
      const options = { 
        year: 'numeric', month: 'long', day: 'numeric', 
        weekday: 'short' 
      };
      document.getElementById("date").textContent = now.toLocaleDateString("ja-JP", options);
      
      const hours = String(now.getHours()).padStart(2, '0');
      const minutes = String(now.getMinutes()).padStart(2, '0');
      document.getElementById("time").textContent = `${hours}:${minutes}`;
    }

    setInterval(updateTime, 1000);
    updateTime();
  </script>
</body>

</html>
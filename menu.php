<!DOCTYPE html>
<html lang="zh-Hant">
<head>
<meta charset="UTF-8">
<title>住一－功能選擇</title>
<style>
body{
  margin:0;
  background:#ffffff;
  font-family:'Noto Sans TC', Arial;
}
.container{
  width:700px;
  margin:40px auto;
  text-align:center;
}
h1{
  margin-bottom:30px;
}
.btn{
  display:block;
  width:100%;
  padding:16px 0;
  margin:14px 0;
  background:#eef1f4;
  border-radius:8px;
  text-decoration:none;
  color:#000;
  font-size:18px;
  border:1px solid #dcdcdc;
}
.btn:hover{
  background:#e2e6ea;
}
.back{
  margin-top:30px;
  color:#ff5a5f;
  text-decoration:none;
  display:inline-block;
}
</style>
</head>
<body>

<div class="container">
  <h1>住一－功能選擇</h1>

  <a href="upload.php" class="btn">上傳房源</a>

  <a href="history.php" class="btn">查詢歷屆租屋資訊</a>

  <a href="map.php" class="btn">查看生活圈與地圖</a>

  <!-- ⭐你負責的功能：環境評估 -->
  <a href="environment.php" class="btn">
    評估居住環境便利性
  </a>

  <!-- ⭐你負責的功能：租屋申請 -->
  <a href="apply.php?id=1" class="btn">
    申請租屋
  </a>

  <a href="econtract.php" class="btn">確認電子簽約</a>

  <a href="payment.php" class="btn">查看租期與繳費提醒</a>

  <a href="review.php" class="btn">撰寫評價與續租建議</a>

  <a href="search.php" class="btn">房源資訊與設備查詢</a>

  <a href="index_live.php" class="back">返回上一頁</a>
</div>

</body>
</html>

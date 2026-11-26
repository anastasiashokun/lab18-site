<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <title>%title%</title>
  <meta name="description" content="%meta_desc%">
  <meta name="keywords" content="%meta_key%">
  <style>
    body { font-family: Arial, sans-serif; margin: 0; background: #f5f5f5; }
    #page { max-width: 900px; margin: 0 auto; background: #fff; padding: 20px; }
    #menu a { margin-right: 15px; }
    .banner { background: #ffe9a8; padding: 10px; margin: 10px 0; }
    #auth { float: right; width: 220px; }
    .article { border-bottom: 1px solid #eee; margin-bottom: 10px; }
    .pagination a { margin: 0 4px; padding: 2px 8px; border: 1px solid #aaa; text-decoration: none; }
    .pagination a.active { background: #333; color: #fff; }
    .msg { color: #c00; }
    #search { margin: 10px 0; }
  </style>
</head>
<body>
<div id="page">
  <div id="auth">%auth_user%</div>
  <h1>Test.Local</h1>
  <div id="menu">%menu%</div>
  <form id="search" method="post" action="%address%index.php">
    <input type="hidden" name="action" value="search">
    <input type="text" name="q" placeholder="Пошук по сайту" value="%search_value%">
    <button type="submit">Шукати</button>
  </form>
  <div id="banners">%banners%</div>
  <div id="top">%top%</div>
  <div id="middle">%middle%</div>
  <div id="bottom">%bottom%</div>
</div>
</body>
</html>

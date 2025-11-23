<?php
$host = 'localhost';
$dbname = 'Cyber_Quest';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>

<body>

<style>
  /*  Google Translate */
  #google_translate_element {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 1000;
      font-family: 'Arial', sans-serif;
  }

  /* The button that contains the menu */
  .goog-te-gadget .goog-te-combo {
      padding: 10px 18px;
      font-size: 15px;
      font-weight: 600;
      border: none;
      border-radius: 30px;
      background: linear-gradient(135deg, #4285F4, #34A853, #FBBC05, #EA4335);
      color: white;
      cursor: pointer;
      outline: none;
      transition: all 0.3s ease;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      background-size: 300% 300%;
      animation: gradientMove 6s ease infinite;
  }

  /* حركة الألوان */
  @keyframes gradientMove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
  }

  /* تأثير عند المرور بالماوس */
  .goog-te-gadget .goog-te-combo:hover {
      transform: scale(1.05);
      box-shadow: 0 6px 14px rgba(0,0,0,0.3);
  }

  /* إخفاء النص الافتراضي "Powered by" */
  .goog-te-gadget {
      font-size: 0 !important;
  }

  /* إخفاء شعار Google Translate */
  .goog-logo-link {
      display: none !important;
  }

  .goog-te-gadget > div {
      display: inline-block;
  }
</style>

<div id="google_translate_element"></div>

<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'en', //Site language
            includedLanguages: 'ar,en', //Available languages
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE
        }, 'google_translate_element');
    }
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

</body>

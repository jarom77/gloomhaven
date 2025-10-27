<html>
  <head>
    <meta charset="UTF-8">
    <title>Gloomhaven Play Mat</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="character.css">
  </head>

  <body>
    <div id="action">
<!--      <div class="action-tile"><div class="action">Hand</div></div>
      <div class="action-tile"><div class="action">Discard</div></div>
      <div class="action-tile"><div class="action">Lost</div></div>-->
      <table>
      <tr><td class="action-tile"><div class="action">Hand</div></td></tr>
      <tr><td class="action-tile"><div class="action">Discard</div></td></tr>
      <tr><td class="action-tile"><div class="action">Lost</div></td></tr>
      </table>
    </div>
    <table id="main">
      <tr style="height: 8%;"></tr>
      <tr style="height: 75%;"><td class="character" colspan="3"><!--<img src="https://jaromc.com/gloomhaven/images/spellweaver/character.jpg" height="auto"/>--></td></tr>
      <tr style="height: 2%;"></tr>
      <tr height="15%"><td class="button-tile"><div class="button">Modifier</div></td><td class="button-tile"><div class="button">Short Rest</div></td><td class="button-tile"><div class="button">Long Rest</div></td></tr>
    </table>
    <div id="persistence">
      <div id="active">
        <div class="active">Active 1</div>
      </div>
      <div class="meter" id="health">Health</div>
      <div class="meter" id="experience">XP</div>
    </div>
    <div id="items">
      <div class="item">Boots of Striding</div>
    </div>
  </body>
</html>

<html>
<head>
<title>ANDROID NETRUNNER page</title>
    <!-- Bootstrap core CSS -->
    <link href="/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/home.css" rel="stylesheet">
    <meta charset="UTF-8">
<style>
  body { 
/*	background-image:url('img/ub-wallp.jpg'); 
	background-color: #0033cc;
*/

/* Permalink - use to edit and share this gradient: https://colorzilla.com/gradient-editor/#3b679e+0,2b88d9+50,207cca+51,7db9e8+100;Blue+Gloss+%232 */

  background:
        radial-gradient(
            ellipse at 15% 20%,
            rgba(120, 50, 255, 0.42) 0%,
            transparent 50%
        ),
        radial-gradient(
            ellipse at 85% 75%,
            rgba(0, 210, 255, 0.35) 0%,
            transparent 50%
        ),
        radial-gradient(
            ellipse at 70% 10%,
            rgba(255, 30, 150, 0.30) 0%,
            transparent 45%
        ),
        radial-gradient(
            ellipse at 40% 90%,
            rgba(40, 100, 255, 0.30) 0%,
            transparent 50%
        ),
        linear-gradient(
            135deg,
            #142e50 0%,
            #35245c 35%,
            #25265a 65%,
            #182044 100%
        );

    background-attachment: fixed;
    background-size: cover;
    color: #e8faff;  
  }
  a, a:visited {  color: #ffffff; }
  h3, h4 {  color: #3388bb; }
  .container{ text-align:left; border:1px solid #666; }
  ._img{ display:inline-block; margin:5px 20px; padding:5px; border:1px solid #CCC; }
  ._text{ display:inline-block; margin:5px 20px; padding:5px; border:1px solid #CCC; top: 0px; }
  ._exa{ display:inline-block; margin:2px 1px; padding:2px; border:1px solid #CCC; top: 0px; vertical-align: text-top;}

  .gold-filter {
    filter: invert(84%) sepia(26%) saturate(1000%) hue-rotate(3deg) brightness(105%) contrast(106%);
}
</style>
<!-- Matomo -->
<script type="text/javascript">
  var _paq = _paq || [];
  /* tracker methods like "setCustomDimension" should be called before "trackPageView" */
  _paq.push(['trackPageView']);
  _paq.push(['enableLinkTracking']);
  (function() {
    var u="/matomo/";
    _paq.push(['setTrackerUrl', u+'piwik.php']);
    _paq.push(['setSiteId', '1']);
    var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];
    g.type='text/javascript'; g.async=true; g.defer=true; g.src=u+'piwik.js'; s.parentNode.insertBefore(g,s);
  })();
</script>
<!-- End Matomo Code -->

</head>
<body>
<div class="container-fluid">

  <div class="_exa">
    <h4>PAGES</h4>
      <ul>
        <li> <a href="/tools.php" target="_blank"><b>TOOLS</b></a> 
             <a href="/godot.php" target="_blank"><b>GODOT</b></a>
             <a href="/inspire.php" target="_blank"><b>INSPIRE</b></a> </li>
        <li> <a href="/pixelart/" target="_blank"><b>PIXELART</b></a> 
             <a href="/nihongo.php" target="_blank"><b>NIHONGO</b></a>
             <a href="/ai.php" target="_blank"><b>AI</b></a> </li>
        <li> <a href="/retro.php" target="_blank"><b>RETRO</b></a>
             <a href='/training'>training</a>/<a href="https://www.masayume.it/training">remote</a></li>
      </ul>

    <h4>TOOLS</h4>
      <ul>
        <li> <a href="LINK_URL" target="_blank"><b>TITLE</b></a> </li>
      </ul>


  </div>




  <div class="_exa">

    <h4>PLAY ONLINE</h4>
      <ul>
        <li> <a href="https://namald.github.io/anra/engine.html" target="_blank"><b>ANRA</b></a> 
             <a href="https://github.com/NamalD/anra" target="_blank"><b>github</b></a> </li>
        <li> <a href="https://chatgpt.com/c/6b36c6bf-718c-83eb-a64c-203da9b124f5" target="_blank"><b>chatgpt (chrome)</b></a> </li>
      </ul>


    <h4>Resources</h4>
      <ul>
        <li> <a href="https://netrunnerdb.com/" target="_blank"><b>NetrunnerDB</b></a> </li>
        <li> <a href="https://www.jinteki.net/" target="_blank"><b>jinteki.net</b></a> </li>
        <li> <a href="https://www.reddit.com/r/Netrunner" target="_blank"><b>subreddit</b></a> </li>
        <li> <a href="https://netrunnerdb.com/en/decklists/dotw" target="_blank"><b>Decklists</b></a> </li>
        <li> <a href="https://github.com/Null-Signal-Games/netrunner-cards-json" target="_blank"><b>cards.json</b></a> </li>
      </ul>


  </div>

  <div class="_exa">

    <!-- php_image_show -->
    <?php
      $ai_dirs    = array('inspire/@CARDS/NETRUNNER/RUNNER/');
      $directory  = $ai_dirs[array_rand($ai_dirs, 1)];
      $images     = glob($directory . '*.{jpg,jpeg,png,gif,svg,webp}', GLOB_BRACE);
      $image      = $images[array_rand($images)];
      $imagefile  = $image;
      echo "      <img src=\"" . $imagefile . "\" title=\"$imagefile\" width=\"360\">";

    ?>

    <p>
      <a href="/cosmo/cosmogony02"> cosmogony </a>
    </p>
<!--
    <br />
      <h4>PROJECTS done</h4>
          <ul>
          </ul>
-->

  </div>
 
  
  <div class="_exa">

    <h4>RUNNER DECKS</h4>
      <ul>
        <li><a href="https://netrunnerdb.com/en/decklist/c3987d16-da8b-486b-b399-530fc7bd3abd/regslop-1st-profwacube-draft-" target="_blank"><b>regslop</b></a>
        <li><a href="https://netrunnerdb.com/en/decklist/7cdc04a0-346d-4731-acac-6c5406df4c7b/eternal-gratitude-3rd-at-worlds-2026-" target="_blank"><b>eternal-gratitude</b></a>
        <li><a href="https://netrunnerdb.com/en/decklist/adc2d4ee-0355-483d-a8a1-1d133b5008e2/2goods-bling-4th-torino-ctk-2026" target="_blank"><b>2Goods Bling</b></a>
<!--
        <li><a href="https://managathering.com/manarocks.html" target="_blank"><b>manarocks</b></a>
        <li><a href="https://www.wargamer.com/magic-the-gathering/planeswalkers" target="_blank"><b>planeswalkers</b></a>
        <li><a href="https://archidekt.com/sandbox" target="_blank"><b>archidekt</b></a>
        <li><a href="https://edhrec.com/cards/progenitus" target="_blank"><b>EDHREC</b></a>
        <li><a href="https://aetherhub.com/Deck/Builder/" target="_blank"><b>aetherhub</b></a>
        <li><a href="https://www.reddit.com/r/mtg/" target="_blank"><b>reddit MTG</b></a>
        <li><a href="https://www.reddit.com/r/MagicArena/" target="_blank"><b>reddit Arena</b></a>
        <li><a href="https://mtgazone.com/decks/" target="_blank"><b>MTGA zone</b></a>
        <li><a href="https://mtga.untapped.gg/" target="_blank"><b>MTGA untapped</b></a>
        <li><a href="https://mtgaassistant.net/Meta/Standard-BO1/Deck/mono-red-1358633" target="_blank"><b>MTGA Assistant</b></a>
-->
      </ul>

  </div>


  <div class="_exa">

    <h4>CORPO Decks</h4>
      <ul>
        <li><a href="https://netrunnerdb.com/en/decklist/a0382483-094b-4507-8a96-7caa6ea0ecbf/absolution-is-denied-for-those-who-run"><b>Absolution Denied</b></a></li>  
        <li><a href="https://netrunnerdb.com/en/decklist/b302d171-026d-421d-a316-c8abb21e8769/drift-barbie-na-invitational-"><b>Drift Barbie</b></a></li>  
<!--
        <li><a href="https://proxyprint.taxiera.net/" title="size: 198.20mm x 274.40mm"><b>3. proxyprint</b></a></li>  
        <li><a href=""></a>&nbsp;</li>
        <li><a href="https://docs.google.com/document/d/1rVTHHWlpvOnb-o8hoZHcROqHjDtos71qqHIhfShXCO4/edit?tab=t.0"><b>google doc</b></a></li>  
        <li><a href="https://www.youtube.com/watch?v=cjayDpUrgUk"><b>Crycry video</b></a></li>  
-->
      </ul>


    <h4>MTG Design</h4>
      <ul>
        <li><a href="https://masayune.it/blog/content/making-magic"><b>Making Magic</b></a></li>  

      </ul>

    <h4>BUY/SELL</h4>
      <ul>
        <li><a href="https://www.cardtrader.com/cards/vivi-ornitier-final-fantasy"><b>cardtrader</b></a></li>  
      </ul>

  </div>


  <div class="_exa">

    <!-- php_image_show -->
    <?php
      $ai_dirs    = array('inspire/@CARDS/NETRUNNER/CORPORATION/');
      $directory  = $ai_dirs[array_rand($ai_dirs, 1)];
      $images     = glob($directory . '*.{jpg,jpeg,png,gif,svg,webp}', GLOB_BRACE);
      $image      = $images[array_rand($images)];
      $imagefile  = $image;
      echo "      <img src=\"" . $imagefile . "\" title=\"$imagefile\" width=\"350\">";

    ?>

  </div>

  <div class="_exa">

    <!--
      Magic the Gathering Expansion Symbols: https://keyrune.andrewgioia.com/icons.html
      repo: https://github.com/andrewgioia/keyrune/

      file: https://github.com/andrewgioia/keyrune/archive/master.zip
    -->
    <h4>EXPANSIONS</h4>
    
      <li> <a href="https://keyrune.andrewgioia.com/icons.html" target="_blank"><b>Exp ICONS ★</b></a>
      <details>
        <summary><strong><b>★★★ ⬇️⬇️⬇️</b></strong></summary> <!-- ALSO on INSPIRE,UNITY,PIXELART,TOOLS -->
          <p>
            <ul>

<!--
              <li> <a href="https://scryfall.com/sets/acr/" target="_blank">
                <img src="keyrune/svg/acr.svg" class="gold-filter" /> 
                &nbsp;<b>EXP_NAME (ACR)</b></a>
-->

              <li> <a href="https://scryfall.com/sets/sos/" target="_blank">
                <img src="keyrune/svg/sos.svg" class="gold-filter" /> 
                &nbsp;<b>Secrets of Strixhaven (SOS)</b></a>

              <li> <a href="https://scryfall.com/sets/tmt/" target="_blank">
                <img src="keyrune/svg/tmt.svg" class="gold-filter" /> 
                &nbsp;<b>Teenage Mutant Ninja Turtles (TMT)</b></a>

              <li> <a href="https://scryfall.com/sets/ecl/" target="_blank">
                <img src="keyrune/svg/ecl.svg" class="gold-filter" /> 
                &nbsp;<b>Lorwyn Eclipsed (ECL)</b></a>

              <li> <a href="https://scryfall.com/sets/tla/" target="_blank">
                <img src="keyrune/svg/tla.svg" class="gold-filter" /> 
                &nbsp;<b>Avatar: The Last Airbender (TLA)</b></a>

              <li> <a href="https://scryfall.com/sets/eoe/" target="_blank">
                <img src="keyrune/svg/eoe.svg" class="gold-filter" /> 
                &nbsp;<b>Edge of Eternities (EOE)</b></a>

              <li> <a href="https://scryfall.com/sets/fin/" target="_blank">
                <img src="keyrune/svg/fin.svg" class="gold-filter" /> 
                &nbsp;<b>Final Fantasy (FIN)</b></a>

              <li> <a href="https://scryfall.com/sets/tdm/" target="_blank">
                <img src="keyrune/svg/tdm.svg" class="gold-filter" /> 
                &nbsp;<b>Tarkir: Dragonstorm (TDM)</b></a>

              <li> <a href="https://scryfall.com/sets/dft/" target="_blank">
                <img src="keyrune/svg/dft.svg" class="gold-filter" /> 
                &nbsp;<b>Aetherdrift (DFT)</b></a>

              <li> <a href="https://scryfall.com/sets/dsk/" target="_blank">
                <img src="keyrune/svg/dsk.svg" class="gold-filter" /> 
                &nbsp;<b>Duskmourn: House of Horror (DSK)</b></a>

              <li> <a href="https://scryfall.com/sets/blb/" target="_blank">
                <img src="keyrune/svg/blb.svg" class="gold-filter" /> 
                &nbsp;<b>Bloomburrow (BLB)</b></a>

              <li> <a href="https://scryfall.com/sets/stx/" target="_blank">
                <img src="keyrune/svg/stx.svg" class="gold-filter" /> 
                &nbsp;<b>Strixhaven: School of Mages (STX)</b></a>

              <li> <a href="https://scryfall.com/sets/woe/" target="_blank">
                <img src="keyrune/svg/woe.svg" class="gold-filter" /> 
                &nbsp;<b>Wilds of Eldraine (WOE)</b></a>

              <li> <a href="https://scryfall.com/sets/lci/" target="_blank">
                <img src="keyrune/svg/lci.svg" class="gold-filter" /> 
                &nbsp;<b>Lost Caverns of Ixalan (LCI)</b></a>

              <li> <a href="https://scryfall.com/sets/mkm/" target="_blank">
                <img src="keyrune/svg/mkm.svg" class="gold-filter" /> 
                &nbsp;<b>Murders at Karlov Manor (MKM)</b></a>





            </ul>
          </p>
      </details>

  </div>

  <div class="_exa">
    <!-- php_image_show -->
    <?php
      $ai_dirs    = array('inspire/@CARDS/NETRUNNER/RUNNER/');
      $directory  = $ai_dirs[array_rand($ai_dirs, 1)];
      $images     = glob($directory . '*.{jpg,jpeg,png,gif,svg,webp}', GLOB_BRACE);
      $image      = $images[array_rand($images)];
      $imagefile  = $image;
      echo "      <img src=\"" . $imagefile . "\" title=\"$imagefile\" width=\"340\">";

    ?>

    <br clear="all"><br>

  </div>

  <div class="_exa">
    <!-- php_image_show -->
    <?php
      $ai_dirs    = array('inspire/@CARDS/NETRUNNER/RUNNER/');
      $directory  = $ai_dirs[array_rand($ai_dirs, 1)];
      $images     = glob($directory . '*.{jpg,jpeg,png,gif,svg,webp}', GLOB_BRACE);
      $image      = $images[array_rand($images)];
      $imagefile  = $image;
      echo "      <img src=\"" . $imagefile . "\" title=\"$imagefile\" width=\"340\">";

    ?>

    <br clear="all"><br>

  </div>


  <div class="_exa">
    <!-- php_image_show -->
    <?php
      $ai_dirs    = array('inspire/@CARDS/NETRUNNER/CORPORATION/');
      $directory  = $ai_dirs[array_rand($ai_dirs, 1)];
      $images     = glob($directory . '*.{jpg,jpeg,png,gif,svg,webp}', GLOB_BRACE);
      $image      = $images[array_rand($images)];
      $imagefile  = $image;
      echo "      <img src=\"" . $imagefile . "\" title=\"$imagefile\" width=\"340\">";

    ?>

    <br clear="all"><br>

  </div>



  <div class="_exa">
    <!-- php_image_show -->
    <?php
      $ai_dirs    = array('inspire/@CARDS/NETRUNNER/CORPORATION/');
      $directory  = $ai_dirs[array_rand($ai_dirs, 1)];
      $images     = glob($directory . '*.{jpg,jpeg,png,gif,svg,webp}', GLOB_BRACE);
      $image      = $images[array_rand($images)];
      $imagefile  = $image;
      echo "      <img src=\"" . $imagefile . "\" title=\"$imagefile\" width=\"340\">";

    ?>

    <br clear="all"><br>

  </div>


</div> <!-- container -->

<!-- FOOTER -->
</body>
</html>

<?php
//--------------------------------------------------------------------
//
// The analytics code
//
//--------------------------------------------------------------------
function lm_google_analytics()
{
  ?>
  <!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-144027140-13"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-144027140-13');
</script>

  <?php
};

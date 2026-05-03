<?php echo doctype('xhtml1-trans'); ?>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <?php $this->view->metas(); ?>
    	<!-- OG Meta Tags to improve the way the post looks when you share the page on Facebook, Twitter, LinkedIn -->
    <meta property="og:site_name" content="" /> <!-- website name -->
    <meta property="og:site" content="" /> <!-- website link -->
    <meta property="og:title" content="" /> <!-- title shown in the actual shared post -->
    <meta property="og:description" content="" /> <!-- description shown in the actual shared post -->
    <meta property="og:image" content="" /> <!-- image link, make sure it's jpg -->
    <meta property="og:url" content="" /> <!-- where do you want your post to link to -->
    <meta name="twitter:card" content="summary_large_image" /> <!-- to have large image post format in Twitter -->
    <meta name="google-site-verification" content="lOalnHpjQMM9cYq0PXdFoqBi7cyvro06zfp1CSRBUkA" />
    <meta name="msvalidate.01" content="BABB33B467A8A0C6297C1DA67A4DAB27" />
    <?php $this->view->title(); ?>
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tw-elements/dist/css/tw-elements.min.css" />
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <!-- <link rel="stylesheet" href="<?php // echo base_url('assets/bt/css/bootstrap.css'); ?>"/> -->
    <link rel="stylesheet" href="<?php echo base_url('assets/bt/css/bootstrap-theme.css'); ?>"/>
    <!-- <script src="https://cdn.tailwindcss.com/3.3.0"></script> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <script src='https://www.hCaptcha.com/1/api.js' async defer></script>
    <?php $this->view->asset('css'); ?>
    <?php echo link_tag( base_url().'assets/images/favicon.ico', 'assets/images/shortcut icon', 'image/ico'); ?>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-N8B7E2XQY8"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-N8B7E2XQY8');
    </script>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-KZZD4HHM');</script>
    <!-- End Google Tag Manager -->
    <link rel="canonical" href="<?php echo base_url($_SERVER['REQUEST_URI']); ?>" />
  </head>
  <body data-spy="scroll" data-target=".fixed-top">
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KZZD4HHM"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <?php $this->view->partial('common/_nav'); ?>
    <?php echo $yield; ?>
    <?php $this->view->partial('common/_footer'); ?>
    <?php $this->view->partial('common/_copyright'); ?>
    <?php $this->view->asset('js'); ?>
    <!-- <script src="https://cdn.jsdelivr.net/npm/tw-elements/dist/js/index.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/tw-elements/dist/js/tw-elements.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="<?php echo base_url('assets/bt/js/bootstrap.js'); ?>"></script>
    <script src="<?php echo base_url('assets/js/scripts.js'); ?>" ></script>
  </body>
</html>

<!DOCTYPE html>
<html lang="en">
  <head>
    @include('home.css')
  </head>
  <body class="main-layout">
    <!-- loader  -->
    <div class="loader_bg">
      <div class="loader"><img src="images/loading.gif" alt="#"/></div>
    </div>
    <!-- end loader -->

    <!-- header -->
    <header>
      @includeIf('home.header')
    </header>
    <!-- end header inner -->

    <!-- banner -->
    @includeIf('home.slider')
    <!-- end banner -->

    <!-- about -->
    @includeIf('home.about')
    <!-- end about -->

    <!-- our_room -->
    @includeIf('home.room')
    <!-- end our_room -->

    <!-- gallery -->
    @includeIf('home.gallery')
    <!-- end gallery -->

    <!-- blog -->
    @includeIf('home.blog')
    <!-- end blog -->

    <!-- contact -->
    @includeIf('home.contact')
    <!-- end contact -->

    <!--  footer -->
    @includeIf('home.footer')
    <!-- end footer -->

    @includeIf('home.js')
  </body>
</html>
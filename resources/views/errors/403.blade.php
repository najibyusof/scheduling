<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <!--IE Compatibility modes-->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!--Mobile first-->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>403</title>

    <link href="{{ asset('/css/403.css') }}" rel="stylesheet" />

</head>

<body>
  <section id="not-found">
     <div id="clouds">
            <div class="cloud x1"></div>
            <div class="cloud x1_5"></div>
            <div class="cloud x2"></div>
            <div class="cloud x3"></div>
            <div class="cloud x4"></div>
            <div class="cloud x5"></div>
        </div>
        <div class='c'>
            <div class='_403'>403</div>
            <hr>
            <div class='_1'>{!! $exception->getMessage() !!}</div>
            <div class='_2'></div>
            <a class='btn' href='{{ url()->previous() }}'>BACK</a>
        </div>
</body>

</html>

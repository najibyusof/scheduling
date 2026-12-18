<!DOCTYPE html>
<html lang="en" dir="ltr">
    <head>
        <meta charset="utf-8">
        <title></title>
        <style type="text/css">
            .thstyle {
                text-align: center;
                word-wrap: break-word;
                width: 50px;
            }
            .dvstyle {
                padding: 5px 5px 5px 5px;
                text-align: center;
                border-style: solid;
                margin: 2px 2px 2px 2px;
                font-weight: bold;
            }
        </style>
    </head>
    <body>
        <div class="box" id="dvResult">
        	<div class="box-body">
        		<div id="listResult">
        			<div class="row">
        				<div class="col-md-12">

        					<span><img src="{{ str_replace('\\', '/', public_path('images/scheduling_logo.png')) }}" height="70" width="70" style="margin-left: 30px; float:left;"></span>

        					<center><b>
        						<div style="font-size: 20px;">CLASS SCHEDULING SYSTEM</div>
        						<div id="objTitle">{{ $objTitle }}</div>
                                <div id="viewResultObjTitle2">{{ $objTitle2 }}</div>
                                <div id="viewResultObjTitle3">{{ $objTitle3 }}</div>
                            </b></center>
        				</div>
        			</div>
                </div>
                <br>
                <br>
                
                <div id="viewResult" class="row">
                    <div>
                        {!! $result !!}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>

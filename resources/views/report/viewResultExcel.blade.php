@php
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=classtimetable.xls");
@endphp
<!DOCTYPE html>
<html lang="en" dir="ltr">
    <head>
        <meta charset="utf-8">
        <title></title>
    </head>
    <body>
        <div class="box" id="dvResult">
        	<div class="box-body">
        		<div id="listResult">
        			<div class="row">
        				<div class="col-md-12">                        
        					<center>
        						                        						<h2>Class Scheduling System</h2>
                                <h3 id="objTitle">{{ $objTitle }}</h3>
                                <h4 id="viewResultObjTitle2">{{ $objTitle2 }}</h4>
                                <h5 id="viewResultObjTitle3">{{ $objTitle3 }}</h5>
        					</center>
        				</div>
        			</div>
        		</div>
                <div id="viewResult" class="row" style="margin-bottom: 20px;">
                    {{!! $result !!}}
                </div>
            </div>
        </div>
    </body>
</html>

<style type="text/css">

</style>

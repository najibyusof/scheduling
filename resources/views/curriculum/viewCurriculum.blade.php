@extends('layouts.master')

@section('content')
<div class="col-md-12">
	<div class="col-md-12">
		<div class="card">
			<div class="card-content">
				<div class="row">
					<ul class="nav">
						<li><a data-toggle="collapse" href="#program" class="btn btn-sm btn-info"><i class="fa fa-plus">Program</i></a>
							<div class="collapse" id="program">
							<ul class="nav">
								<li>Program A <a href="#" class="btn btn-sm btn-info"><i class="fa fa-plus">Study Plan</i></a>
									<ul class="nav">
										<li>Study Plan 1 <a href="#" class="btn btn-sm btn-info"><i class="fa fa-plus">Semester</i></a>
											<ul class="nav">
												<li>Semester 1 <a href="#" class="btn btn-sm btn-info"><i class="fa fa-plus">Course</i></a></li>
											</ul>
										</li>
									</ul>
								</li>
								<li>Program B <a href="#" class="btn btn-sm btn-info"><i class="fa fa-plus">Study Plan</i></a>
									<ul class="nav">
										<li>Study Plan 1 <a href="#" class="btn btn-sm btn-info"><i class="fa fa-plus">Semester</i></a></li>
									</ul>
								</li>
							</ul>
							</div>
						</li>						
					</ul>
				</div>
			</div>
			<div class="card-footer"></div>
		</div>
	</div>
	<div class="col-md-4">
		<div class="card">
			<div class="card-content"></div>
			<div class="card-footer"></div>
		</div>
	</div>
	<div class="col-md-4">
		<div class="card">
			<div class="card-content"></div>
			<div class="card-footer"></div>
		</div>
	</div>
</div>
@endsection
@push('scripts')

@endpush
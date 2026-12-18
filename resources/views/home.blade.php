@extends('layouts/master')

@section('content')

<div>
	<h3>Dashboard</h3>
</div>
<div class="card">
    <div class="card-content">
        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        You are logged in!
    </div>
</div>

@endsection

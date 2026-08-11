@extends('layouts.app')

@section('title','Dashboard')

@section('css')
<style>
.app-content{
    padding: 0 !important;
}

.dashboard-bg{
    width: 100%;
    min-height: calc(100vh - 115px);
    background-image: url("{{ asset('foto8.jpg') }}");
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
}

.dashboard-overlay{
    width: 100%;
    min-height: calc(100vh - 115px);
    background: rgba(255,255,255,0.55);
    display: flex;
    justify-content: center;
    align-items: flex-start;
    padding-top: 40px;
}

.dashboard-title{
    text-align: center;
    color: #1b2a4e;
}

.dashboard-title h3{
    font-weight: bold;
    margin-bottom: 5px;
}

.dashboard-title h4{
    font-weight: 600;
}
</style>
@endsection

@section('content')

<div class="dashboard-bg">
    <div class="dashboard-overlay">

        <div class="dashboard-title">
            <h3>RANCANG BANGUN MEDIA PEMBELAJARAN DIGITAL BERBASIS WEB</h3>
            <h4>PADA UPT SDN LEMBANG BAU NO. 16 KEPULAUAN SELAYAR</h4>
        </div>

    </div>
</div>

@endsection

@section('js')
@endsection
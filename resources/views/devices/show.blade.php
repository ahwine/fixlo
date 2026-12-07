@extends('layouts.public')

@section('title', $device->name . ' - Fixlo')

@section('content')
    @include('partials.device-manual', [
        'category' => $device->category,
        'brand' => $device->brand,
        'device' => $device,
        'problems' => $problems,
        'guides' => $guides,
        'flows' => $flows,
        'overallScore' => $overallScore,
        'serviceCenters' => $serviceCenters,
        'essentialTools' => $essentialTools,
        'deviceToolIds' => $deviceToolIds,
    ])
@endsection

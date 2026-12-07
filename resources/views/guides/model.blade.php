@extends('layouts.public')

@section('title', 'Panduan Servis ' . $device->name . ' - Fixlo')

@section('content')
    @include('partials.device-manual', [
        'category' => $category,
        'brand' => $brand,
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

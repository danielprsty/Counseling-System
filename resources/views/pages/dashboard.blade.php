@extends('layouts.app')
@section('title', 'Dashboard')
@section('subtitle', 'Dashboard')

@section('content')
<div class="row">
  @php
    $cards = [
       ['title' => 'Total Konseling', 'icon' => 'work', 'bg' => 'dark', 'value' => $total_konseling ?? 0, 'detail' => route('daftar-konseling.index')],
        ['title' => 'Total Siswa', 'icon' => 'person', 'bg' => 'primary', 'value' => $total_siswa ?? 0, 'detail' => route('siswa.index')],
        ['title' => 'Waiting', 'icon' => 'hourglass_empty', 'bg' => 'success', 'value' => $total_waiting ?? 0, 'detail' => route('daftar-konseling.index')],
        ['title' => 'Done', 'icon' => 'done_all', 'bg' => 'info', 'value' => $total_done ?? 0, 'detail' => route('daftar-konseling.index')],
    ];
  @endphp

  @foreach ($cards as $card)
  <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card shadow-sm border-0">
      <div class="card-header p-3 pb-2 d-flex justify-content-between align-items-center" style="min-height: 80px;">
        <div class="icon icon-lg icon-shape bg-gradient-{{ $card['bg'] }} shadow-{{ $card['bg'] }} text-center border-radius-xl">
          <i class="material-icons opacity-10">{{ $card['icon'] }}</i>
        </div>
        <div class="text-end">
          <p class="text-sm mb-0 text-capitalize">{{ $card['title'] }}</p>
          <h4 class="mb-0">{{ $card['value'] }}</h4>
        </div>
      </div>
      <hr class="dark horizontal my-0">
      <div class="card-footer p-3 text-end">
        <a href="{{ $card['detail'] }}" class="text-sm text-primary font-weight-bolder mb-0">Detail</a>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endsection

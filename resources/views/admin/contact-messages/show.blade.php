@extends('layouts.admin')

@section('title', 'Detail Pesan Kontak')
@section('page-title', 'Detail Pesan Kontak')

@section('content')
   <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 fw-semibold mb-0">Detail Pesan Kontak</h1>
      <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   <div class="card shadow-sm">
      <div class="card-header bg-body d-flex justify-content-between align-items-center">
         <span class="fw-semibold">{{ $message->title }}</span>
         <span class="small text-body-secondary">{{ $message->created_at?->format('d/m/Y H:i') }}</span>
      </div>
      <div class="card-body">
         <dl class="row mb-4">
            <dt class="col-sm-3">Nama</dt>
            <dd class="col-sm-9">{{ $message->name }}</dd>

            <dt class="col-sm-3">Surel</dt>
            <dd class="col-sm-9">
               <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
            </dd>

            <dt class="col-sm-3">Telepon</dt>
            <dd class="col-sm-9">{{ $message->phone ?: '—' }}</dd>
         </dl>

         <hr>

         <div style="white-space: pre-line;">{{ $message->message }}</div>
      </div>
      <div class="card-footer bg-body text-end">
         <form method="post" action="{{ route('admin.contact-messages.destroy', $message) }}" class="d-inline"
            onsubmit="return confirm('Hapus pesan ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus Pesan</button>
         </form>
      </div>
   </div>
@endsection

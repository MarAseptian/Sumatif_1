
@extends('layouts.app')

@section('content')
<div style="display: flex; justify-content: center; align-items: center; height: 100vh;">
    <div style="text-align: center; max-width: 300px; background-color: #fff; padding: 20px; border-radius: 10px; box-shadow: 0px 2px 6px rgba(0,0,0,0.1);">
        
        
        <div style="width: 100px; height: 100px; background-color: #ddd; border-radius: 50%; margin: 0 auto; position: relative;">
            
           
        </div>

        
        <p style="color: gray; font-size: 14px; margin-top: 10px;">
            {{ '@' . ($student->username ?? 'username_siswa') }}
        </p>

        
        <h2 style="margin: 0; font-size: 20px; font-weight: bold;">
            {{ $student->nama ?? 'Nama Siswa' }} ⚔️
        </h2>

        
        <p style="margin: 5px 0; font-size: 14px; color: gray;">
            {{ ($student->kelas ?? 'Kelas') . ' | ' . ($student->hobby ?? 'Hobi') }}
        </p>

        
        <p style="margin-top: 10px; font-size: 14px;">
            {{ $student->deskripsi ?? 'Deskripsi Singkat terkait diri siswa' }}
        </p>

        
        <div style="display: flex; justify-content: center; gap: 10px; margin-top: 15px;">
           
        </div>

    </div>
</div>
@endsection
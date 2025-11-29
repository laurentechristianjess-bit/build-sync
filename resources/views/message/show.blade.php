@extends('layout.message')

@section('content')
    <div class="container my-5" style="max-width:600px;">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center p-5">
                <h3 class="card-title text-success mb-4" style="font-weight:700;">
                    ✅ Your Order Has Been Approved
                </h3>

                <p class="card-text mb-4" style="font-size:1.1rem; color:#555;">
                    Dear <strong>{{ $message->user->first_name }}</strong>,<br><br>
                    We are pleased to inform you that your order has been successfully approved.
                    You may view the details of your order by accessing your receipt below.
                </p>

                @if ($message->link)
                    <div class="mb-4">
                        <iframe src="{{ $message->link }}" width="100%" height="500px"
                            style="border:none; border-radius:10px;"></iframe>
                    </div>
                    <a href="{{ $message->link }}" target="_blank" class="btn btn-dark">
                        View Full Receipt PDF
                    </a>
                @else
                    <p class="text-danger mt-3">No receipt attached to this message.</p>
                @endif
            </div>
        </div>
    </div>
@endsection

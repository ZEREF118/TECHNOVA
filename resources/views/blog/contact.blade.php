@extends('layouts.blog')
@section('main')
    <div class="container py-5 ">
        <div class="text-center mb-5">
            <h1 class="mb-4">Contactez-nous</h1>
            <p class="mb-4">Vous avez des questions, des suggestions ou souhaitez collaborer avec nous ? N'hésitez pas à nous contacter en utilisant le formulaire ci-dessous.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-6 rounded-3 shadow-sm p-4 bg-light">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Nom</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Votre nom" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="Votre email" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="5" placeholder="Votre message" required>{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Envoyer</button>
                </form>
            </div>
        </div>
    </div>

@endsection
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AI Call</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #edf7ff 0%, #f8fbff 45%, #ffffff 100%);
        }

        .hero-card {
            border: 0;
            border-radius: 24px;
            background: linear-gradient(135deg, #0d6efd, #6ea8fe);
            box-shadow: 0 1rem 3rem rgba(13, 110, 253, 0.18);
        }

        .content-card {
            border: 0;
            border-radius: 20px;
            box-shadow: 0 1rem 2.5rem rgba(15, 23, 42, 0.08);
        }

        .call-item {
            border: 1px solid #e9ecef;
            border-radius: 16px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .call-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.75rem 1.5rem rgba(15, 23, 42, 0.08);
        }
    </style>
</head>
<body class="py-5">
@php($calls = \App\Models\Call::all())
<div class="container">
    <div class="card hero-card text-white mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge rounded-pill bg-light text-primary fw-semibold px-3 py-2 mb-3">AI Voice Assistant</span>
                    <h1 class="display-6 fw-bold mb-3">Make a Surprise Call</h1>
                    <p class="mb-0 fs-5 text-white-50">
                        Save a personalized script, keep your contacts organized, and trigger calls whenever you're ready.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="bg-white bg-opacity-10 rounded-4 p-4">
                        <div class="small text-uppercase text-white-50 mb-2">Saved Calls</div>
                        <div class="display-5 fw-bold">{{ $calls->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success shadow-sm border-0 rounded-4" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card content-card h-100">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h2 class="h4 fw-bold mb-2">Create a New Call</h2>
                        <p class="text-secondary mb-0">Add a phone number and a short message script for the AI to use.</p>
                    </div>

                    <form action="/store" method="POST" class="d-grid gap-3">
                        @csrf

                        <div>
                            <label for="phone" class="form-label fw-semibold">Phone Number</label>
                            <input
                                type="text"
                                id="phone"
                                name="phone"
                                class="form-control form-control-lg"
                                placeholder="Enter phone number"
                                required
                            >
                        </div>

                        <div>
                            <label for="script" class="form-label fw-semibold">Message Script</label>
                            <textarea
                                id="script"
                                name="script"
                                rows="6"
                                class="form-control"
                                placeholder="Write your message..."
                            ></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg">Save Script</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card content-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-2">
                        <div>
                            <h3 class="h4 fw-bold mb-1">Trigger a Call</h3>
                            <p class="text-secondary mb-0">Choose a saved number and start the call instantly.</p>
                        </div>
                    </div>

                    @if($calls->isEmpty())
                        <div class="text-center py-5 px-4 bg-light rounded-4">
                            <h4 class="h5 fw-semibold mb-2">No calls saved yet</h4>
                            <p class="text-secondary mb-0">Create your first script to see it listed here.</p>
                        </div>
                    @else
                        <div class="d-grid gap-3">
                            @foreach($calls as $call)
                                <div class="call-item p-3 p-md-4 bg-white">
                                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                        <div>
                                            <div class="text-secondary small text-uppercase fw-semibold mb-1">Phone Number</div>
                                            <div class="fs-5 fw-bold text-dark">{{ $call->phone }}</div>
                                        </div>
                                        <div class="d-flex flex-column flex-sm-row gap-2">
                                            <a href="/call/{{ $call->id }}" class="btn btn-outline-primary px-4">Call Now</a>
                                            <form action="/call/{{ $call->id }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="btn btn-outline-danger px-4"
                                                    onclick="return confirm('Remove this saved call?')"
                                                >
                                                    Remove
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

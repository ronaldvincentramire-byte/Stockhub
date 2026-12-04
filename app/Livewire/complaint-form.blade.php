@section('content')
<div class="container-fluid">
    <h2>Submit Complaint</h2>
    <div class="card"><div class="card-body">
        @if(session()->has('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <form wire:submit.prevent="save">
            <div class="mb-3">
                <label>Title</label>
                <input wire:model="title" type="text" class="form-control @error('title') is-invalid @enderror">
                @error('title') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="mb-3">
                <label>Category</label>
                <select wire:model="category" class="form-control @error('category') is-invalid @enderror">
                    <option value="">-- Select Category --</option>
                    <option value="Academic">Academic</option>
                    <option value="Facility">Facility</option>
                    <option value="Service">Service</option>
                    <option value="Other">Other</option>
                </select>
                @error('category') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="mb-3">
                <label>Description</label>
                <textarea wire:model="description" rows="4" class="form-control @error('description') is-invalid @enderror"></textarea>
                @error('description') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Submit Complaint</button>
            <a href="{{ route('complaints.index') }}" class="btn btn-secondary">My Complaints</a>
        </form>
    </div></div>
</div>
@endsection

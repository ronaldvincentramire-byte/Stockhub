@if(session('success'))<div class="alert alert-success">✅ {{ session('success') }}</div>@endif
@if($errors->has('general'))<div class="alert alert-danger">⚠️ {{ $errors->first('general') }}</div>@endif
@if($errors->any() && !$errors->has('general'))<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
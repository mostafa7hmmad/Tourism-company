

<link rel="stylesheet" href="{{asset('https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css')}}" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

<div class="container m-5 p-5">

    <div class="d-flex justify-content-between mb-3">

        <a href="{{route('subvideo-us')}}" class="btn btn-sm btn-primary">Back</a>
    </div>
<form method="POST" action="{{ route('Dashboard.subvideo.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>vid</label>
        <input type="file" name="vid" required class="form-control">
        <label>name</label>
        <input type="text" name="name"  class="form-control">
        <lable>Gallary</lable>
<select name="gallery_id" required class="form-control">
        @foreach ($gallary as $s)
            <option value="{{ $s->id }}">{{ $s->name }}</option>
        @endforeach
</select>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</div>


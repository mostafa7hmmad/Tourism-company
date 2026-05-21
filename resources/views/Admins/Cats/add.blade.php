

<link rel="stylesheet" href="{{asset('https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css')}}" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

<div class="container m-5 p-5">

    <div class="d-flex justify-content-between mb-3">

        <a href="{{route('Dashboard.cast')}}" class="btn btn-sm btn-primary">Back</a>
    </div>
<form method="POST" action="{{route('Dashboard.cats.store')}}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>name</label>
        <input type="text" name="name" required class="form-control">
        <label>price</label>
        <input type="text" name="price" required class="form-control">
        <label>day</label>
        <input type="text" name="day" required class="form-control">
        <label>img</label>
        <input type="file" name="img" required class="form-control">

    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</div>



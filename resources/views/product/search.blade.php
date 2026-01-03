<div>
    <!-- It is not the man who has too little, but the man who craves more, that is poor. - Seneca -->
    <form action="{{route('product.search')}}">
        @csrf
    <label style="font-family:Verdana, Geneva, Tahoma, sans-serif;color:rgb(184, 57, 43)">Search :</label>
    <input type="search" name="criteria">
    </form>
</div>

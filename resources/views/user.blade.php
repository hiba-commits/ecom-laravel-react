@include ('product.search')

<div>
  
    <a href="{{route('logout')}}"><img width="80px" src="{{asset('icones/logout.jpg')}}"> </a>
    <a style="margin-left:800px" href="{{route('showcart')}}"><img width="80px" src="{{asset('icones/chart.png')}}"> </a>
    <h2 style="font-family:Verdana, Geneva, Tahoma, sans-serif;color:rgb(81, 81, 141)">Hello {{$login}}, you are {{$priv}}</h2>
    
    <!-- Simplicity is the essence of happiness. - Cedric Bledsoe -->
    <div>
  <table border="2px solid " cellpadding="20" cellspacing="5">
    <thead style="font-family:Verdana, Geneva, Tahoma, sans-serif;color:rgb(81, 81, 141)">
    <tr>
    <th>Id</th>
    <th>Name</th>
    <th>Description</th>
    <th>Production Date</th>
    <th>Type</th>
    <th>Category</th>
    <th>picture</th>
    {{-- <th colspan="3" style="text-align: center;font-size:25px"><a  href="{{route('product.form')}}"><img width="40px" src="{{asset('icones/create.png')}}"></a></th> --}}
   </tr>
   </thead>
        
   @foreach($prods as $prod)
   
   <tr>
    <td>{{$prod->id}}</td>
    <td>{{$prod->name}}</td>
    <td>{{$prod->description}}</td>
    <td>{{$prod->productionDate}}</td>
    <td>{{$prod->type}}</td>
    <td>{{$prod->category->name}}</td>
    <td><img width="80px" src="{{asset('pictures/'.$prod->picture)}}"></td>

    <td> 
      <a href="{{route('product.show',['id'=>$prod->id])}}"><img width="40px" src="{{asset('icones/show.png')}}"> </a>
    </td>

    <td>
        <form action="{{route('addtocart')}}" method="post">
            @csrf
        <input type="hidden" name="id" value="{{$prod->id}}">
        <label style="font-family:Verdana, Geneva, Tahoma, sans-serif;color:rgb(81, 81, 141)">Quantity :</label>
        <input  name="quantity" type='number' max="10" min="1" step='1'><br><br>
        <button style="font-family:Verdana, Geneva, Tahoma, sans-serif;color:rgb(81, 81, 141)" type="submit">Add to cart</button>
        </form>
    </td>
    {{-- <td>
      <a href="{{route('product.del',['id'=>$prod->id])}}"><img width="40px" src="{{asset('icones/drop.png')}}"> </a>
    </td>
    <td>
      <a href="{{route('product.edit',['id'=>$prod->id])}}"><img width="40px" src="{{asset('icones/modify.png')}}"> </a>
    </td> --}}
    
   </tr>
   
   @endforeach

   </table>
</div>
</div>


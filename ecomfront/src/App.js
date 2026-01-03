import { BrowserRouter, Routes, Route } from "react-router-dom";
import Products from "./Components/Products";
import Product from "./Components/Product";
import NoMatch from "./Components/NoMatch";
import AddProduct from "./Components/AddProduct";
import EditProduct from "./Components/EditProduct";
import DeleteProduct from "./Components/DeleteProduct";
import Login from "./Components/Login";


function App() {
  return (
    <BrowserRouter>
      <Routes>

        <Route path="/" element={<h1>Home Page</h1>} />
        <Route path="/products" element={<Products />} />
        <Route path="/product/show/:id" element={<Product />} />
        <Route path="*" element={<NoMatch />} />
        <Route path="/product/create" element={<AddProduct />} />
        <Route path="/product/edit/:id" element={<EditProduct />} />
        <Route path="/product/delete/:id" element={<DeleteProduct />} />
        <Route path="/login" element={<Login />} />

      </Routes>
    </BrowserRouter>
  );
}

export default App;

import { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import axios from "axios";

function Products() {
  const [products, setProducts] = useState([]);

  useEffect(() => {
    axios
      .get("http://localhost/ecom2/public/index.php/api/apiProducts")
      .then((response) => {
        setProducts(response.data.products);
      })
      .catch((error) => {
        console.error("Error loading products:", error);
      });
  }, []);

  return (
    <div>
      <h2>Products</h2>

      <table border="1" width="100%">
        <thead>
          <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Type</th>
            <th>Category</th>
            <th>Picture</th>
            <th colSpan="3">Action</th>
          </tr>
        </thead>

        <tbody>
          {products.map(
            ({ id, name, description, price, type, category, picture }) => (
              <tr key={id}>
                <td>{id}</td>
                <td>{name}</td>
                <td>{description}</td>
                <td>{price}</td>
                <td>{type}</td>
                <td>{category}</td>

                {/* Picture */}
                <td align="center">
                  <img
                    src={`http://localhost/ecom2/public/pictures/${picture}`}
                    alt={name}
                    width="70"
                  />
                </td>

                {/* Show */}
                <td align="center">
                  <Link to={`/product/show/${id}`}>
                    <img src="/icones/show.png" width="22" alt="show" />
                  </Link>
                </td>

                {/* Delete */}
                <td align="center">
                  <Link to={`/product/delete/${id}`}>
                    <img src="/icones/drop.png" width="22" alt="delete" />
                  </Link>
                </td>

                {/* Edit */}
                <td align="center">
                  <Link to={`/product/edit/${id}`}>
                    <img src="/icones/modify.png" width="22" alt="edit" />
                  </Link>
                </td>
              </tr>
            )
          )}
        </tbody>
      </table>

      <div style={{ marginTop: "20px" }}>
        <Link to="/product/create">
          <img src="/icones/create.png" width="24" alt="add" /> Add Product
        </Link>
      </div>
    </div>
  );
}

export default Products;

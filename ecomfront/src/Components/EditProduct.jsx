import { useEffect, useState } from "react";
import { useParams, useNavigate, Link } from "react-router-dom";
import axios from "axios";

function EditProduct() {
  const { id } = useParams();
  const navigate = useNavigate();
  const [product, setProduct] = useState(null);

  useEffect(() => {
    axios
      .get(`http://localhost/ecom2/public/index.php/api/apiProducts/${id}`)
      .then((response) => {
        setProduct(response.data.product ?? response.data);
      });
  }, [id]);

  const updateProduct = (e) => {
    e.preventDefault();

    const data = new FormData();
    data.append("name", document.getElementById("name").value);
    data.append("description", document.getElementById("description").value);
    data.append("price", document.getElementById("price").value);
    data.append("productionDate", document.getElementById("productionDate").value);
    data.append(
      "type",
      document.querySelector('input[name="type"]:checked').value
    );
    data.append("catid", document.getElementById("catid").value);

    const fileInput = document.getElementById("file");
    if (fileInput.files.length > 0) {
      data.append("file", fileInput.files[0]);
    }

    axios
      .post(`http://localhost/ecom2/public/index.php/api/apiProducts/${id}`, data)
      .then(() => navigate("/products"));
  };

  if (!product) return null;

  return (
    <div style={{ maxWidth: "500px", margin: "20px auto" }}>
      <h2>Edit Product</h2>

      <form onSubmit={updateProduct} encType="multipart/form-data">

        <div>
          <label>Name</label><br />
          <input type="text" id="name" defaultValue={product.name} required />
        </div>

        <div>
          <label>Description</label><br />
          <input
            type="text"
            id="description"
            defaultValue={product.description}
            required
          />
        </div>

        <div>
          <label>Price</label><br />
          <input
            type="number"
            id="price"
            defaultValue={product.price}
            required
          />
        </div>

        <div>
          <label>Production Date</label><br />
          <input
            type="date"
            id="productionDate"
            defaultValue={product.productionDate}
            required
          />
        </div>

        {/* ✅ TYPE AS RADIO BUTTONS */}
        <div>
          <label>Type</label><br />

          <label>
            <input
              type="radio"
              name="type"
              value="u"
              defaultChecked={product.type === "Unit"}
            />
            Unit
          </label>

          <br />

          <label>
            <input
              type="radio"
              name="type"
              value="w"
              defaultChecked={product.type === "Weight"}
            />
            Weight
          </label>
        </div>

        <div>
          <label>Category</label><br />
          <select id="catid" defaultValue={product.catid} required>
            <option value="1">Electronics</option>
            <option value="2">Clothes</option>
            <option value="3">Food</option>
          </select>
        </div>

        <div>
          <label>New Picture (optional)</label><br />
          <input type="file" id="file" />
        </div>

        <div style={{ marginTop: "15px" }}>
          <button type="submit">Valider</button>{" "}
          <Link to="/products">Annuler</Link>
        </div>

      </form>
    </div>
  );
}

export default EditProduct;

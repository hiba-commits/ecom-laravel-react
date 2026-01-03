import { useParams, useNavigate } from "react-router-dom";
import { useEffect } from "react";
import axios from "axios";

function DeleteProduct() {
  const navigate = useNavigate();
  const { id } = useParams();

  useEffect(() => {
    axios
      .delete(`http://localhost/ecom2/public/index.php/api/apiProducts/${id}`)
      .then(() => navigate("/products"))
      .catch(() => navigate("/products"));
  }, [id, navigate]);

  return null;
}

export default DeleteProduct;

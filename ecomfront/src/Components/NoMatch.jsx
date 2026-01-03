import { Link } from "react-router-dom";

function NoMatch() {
  return (
    <div style={{ textAlign: "center", marginTop: "50px" }}>
      <h1>Page Not Found</h1>

      <Link to="/products">
        ← Back to Products
      </Link>
    </div>
  );
}

export default NoMatch;

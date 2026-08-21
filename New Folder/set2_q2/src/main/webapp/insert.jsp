<%@ page import="java.sql.*" %>

<%
String name = request.getParameter("product_name");
String code = request.getParameter("product_code");
String priceStr = request.getParameter("price");
String qtyStr = request.getParameter("quantity");

// SERVER SIDE VALIDATION
if(name == null || code == null || priceStr == null || qtyStr == null ||
   name.equals("") || code.equals("") || priceStr.equals("") || qtyStr.equals("")) {
    out.println("All fields are required!");
    return;
}

// Code format validation PRD-XXXX
if(!code.matches("PRD-\\d{4}")) {
    out.println("Invalid Product Code format! Use PRD-1234");
    return;
}

double price = Double.parseDouble(priceStr);
int qty = Integer.parseInt(qtyStr);

Connection con = null;
PreparedStatement checkStmt = null;
PreparedStatement insertStmt = null;

try {
    Class.forName("com.mysql.cj.jdbc.Driver");
    con = DriverManager.getConnection(
        "jdbc:mysql://localhost:3306/inventory_db", "root", "anil"
    );

    // CHECK DUPLICATE
    checkStmt = con.prepareStatement("SELECT * FROM products WHERE product_code=?");
    checkStmt.setString(1, code);
    ResultSet rs = checkStmt.executeQuery();

    if(rs.next()) {
        out.println("Product Code already exists!");
        return;
    }

    // INSERT
    insertStmt = con.prepareStatement(
        "INSERT INTO products VALUES (?, ?, ?, ?)"
    );

    insertStmt.setString(1, code);
    insertStmt.setString(2, name);
    insertStmt.setDouble(3, price);
    insertStmt.setInt(4, qty);

    int i = insertStmt.executeUpdate();

    if(i > 0) {
        out.println("Product inserted successfully!");
    }

} catch(Exception e) {
    out.println(e);
}
%>
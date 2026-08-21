<%@ page import="java.util.*" %>
<html>
<body>

<h2>Your Cart</h2>

<%
String[] cart = (String[]) session.getAttribute("cart");

if (cart != null) {
    for (String book : cart) {
        out.println(book + "<br>");
    }
} else {
    out.println("No books selected");
}
%>

<br>
<a href="index.html">Back to Home</a>

</body>
</html>
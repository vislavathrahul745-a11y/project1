<html>
<body>

<h2>Welcome</h2>

<%
String name = (String) request.getAttribute("name");
%>

Hello <%= name %>

</body>
</html>
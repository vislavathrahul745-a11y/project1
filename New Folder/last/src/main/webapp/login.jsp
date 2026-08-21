<%@ page session="true" %>
<%
    String username = request.getParameter("username");
    String password = request.getParameter("password");

    
    if(username.equals("admin") && password.equals("1234")) {

        session.setAttribute("user", username);

        session.setMaxInactiveInterval(600);

        response.sendRedirect("dashboard.jsp");
    }
    else {
        out.println("<h3>Invalid Username or Password</h3>");
        out.println("<a href='login.html'>Try Again</a>");
    }
%>
<%@ page import="java.sql.*"%>
<%
String url="jdbc:mysql://localhost:3306/company";
String user="root";
String pass="";
Class.forName("com.mysql.cj.jdbc.Driver");
Connection con=DriverManager.getConnection(url,user,pass);
%>
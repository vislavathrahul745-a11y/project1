<%@ page import="java.sql.*" %>

<%

Connection con=null;

try
{

Class.forName("com.mysql.cj.jdbc.Driver");


con = DriverManager.getConnection(
"jdbc:mysql://localhost/company",
"root",
"anil"
);


}
catch(Exception e)
{

out.println(e);

}

%>
<%@ page language="java" contentType="text/html; charset=UTF-8"
    pageEncoding="UTF-8"% import="java.sql.*"%>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Insert title here</title>
</head>
<body>
<%
String username=request.getParameter("uname");
String password=request.getParameter("pass");
try{
	Class.forName("com.mysql.cj.jdbc.Driver");
	Connection con=DriverManager.getConnection("jdbc:mysql://localhost:3306/wtlab","root","9177708489");
	PreparedStatement ps=con.prepareStatement("select * from login where name=?");
			ps.setString(1,username);
	ResultSet rs=ps.executeQuery();
	if(rs.next()){
		String dbPWD = rs.getString("pass");
		if(dbPWD.equals(password)){
			out.println("login successfully");
		}
		else{
			out.println("invalid login");
			
		}
		}
	con.close();
	}
catch(Exception e){
	out.print(e);
}
			
	

%>

</body>
</html>
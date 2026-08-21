<%@ page import="java.sql.*" %>

<%@ include file="db.jsp" %>


<%

String code=request.getParameter("code");

String name=request.getParameter("name");

String price=request.getParameter("price");

String qty=request.getParameter("qty");



if(code==null || name==null || price==null || qty==null)
{

out.println("All fields required");

}

else
{


try
{


PreparedStatement ps=
con.prepareStatement(
"insert into products values(?,?,?,?)"
);



ps.setString(1,code);

ps.setString(2,name);

ps.setDouble(3,Double.parseDouble(price));

ps.setInt(4,Integer.parseInt(qty));



ps.executeUpdate();



out.println("Product Added Successfully");


}

catch(Exception e)
{

out.println("Duplicate Product Code");


}
}


%>
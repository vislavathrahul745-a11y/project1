import jakarta.servlet.ServletException;
import jakarta.servlet.annotation.WebServlet;
import jakarta.servlet.http.*;
import java.io.*;
import java.sql.*;

@WebServlet("/BookServlet")
public class BookServlet extends HttpServlet {

    protected void doGet(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        try {
            Class.forName("com.mysql.cj.jdbc.Driver");

            // ✅ Use your DB (NOT mysql)
            Connection con = DriverManager.getConnection(
                "jdbc:mysql://localhost:3306/userdb",
                "root",
                "root"
            );

            Statement stmt = con.createStatement();
            ResultSet rs = stmt.executeQuery("SELECT * FROM books");

            out.println("<html><body>");
            out.println("<h2>Available Books</h2>");
            out.println("<form action='CartServlet' method='post'>");

            while (rs.next()) {
                out.println("<input type='checkbox' name='book' value='" 
                    + rs.getString("title") + "'>");
                out.println(rs.getString("title") + " - Rs." 
                    + rs.getDouble("price") + "<br>");
            }

            out.println("<input type='submit' value='Add to Cart'>");
            out.println("</form>");
            out.println("</body></html>");

            con.close();

        } catch (Exception e) {
            out.println("Error: " + e.getMessage());
        }
    }
}

import jakarta.servlet.ServletException;
import jakarta.servlet.annotation.WebServlet;
import jakarta.servlet.http.*;
import java.io.IOException;

@WebServlet("/CartServlet")
public class CartServlet extends HttpServlet {

    protected void doPost(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {

        String[] books = request.getParameterValues("book");

        HttpSession session = request.getSession();
        session.setAttribute("cart", books);

        response.sendRedirect("display.jsp");
    }
}

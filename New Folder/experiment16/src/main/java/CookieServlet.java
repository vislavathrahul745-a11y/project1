import jakarta.servlet.*;
import jakarta.servlet.http.*;
import jakarta.servlet.annotation.WebServlet;
import java.io.*;

@WebServlet("/CookieServlet")
public class CookieServlet extends HttpServlet {

    protected void doGet(HttpServletRequest request, HttpServletResponse response)
            throws IOException {

        response.setContentType("text/html");
        PrintWriter out = response.getWriter();

        out.println("<html><body>");
        out.println("<h2>Cookies List</h2>");

        Cookie[] cookies = request.getCookies();

        if (cookies == null) {
            // No cookies → create some
            Cookie c1 = new Cookie("username", "Anil");
            Cookie c2 = new Cookie("course", "WT");

            response.addCookie(c1);
            response.addCookie(c2);

            out.println("<p>No cookies found. New cookies created!</p>");
            out.println("<a href='CookieServlet'>Click again to view cookies</a>");
        } else {
            // Display cookies
            for (Cookie c : cookies) {
                out.println("<p>" + c.getName() + " : " + c.getValue() + "</p>");
            }
        }

        out.println("</body></html>");
    }
}

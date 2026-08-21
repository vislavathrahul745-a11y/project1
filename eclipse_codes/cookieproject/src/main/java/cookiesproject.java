
import javax.servlet.*;

import javax.servlet.http.*;
import java.io.*;

import javax.servlet.annotation.WebServlet;

@WebServlet("/setcookie") // Access at http://localhost:8080/CookieDemo/setcookie
public class CookieExample extends HttpServlet {
    protected void doGet(HttpServletRequest request, HttpServletResponse response) throws IOException {

        // 1️⃣ Create a cookie
        Cookie userCookie = new Cookie("username", "Anil");
        userCookie.setMaxAge(60*60); // 1 hour

        // 2️⃣ Add cookie to response
        response.addCookie(userCookie);

        // 3️⃣ Send response to browser
        response.setContentType("text/html");
        PrintWriter out = response.getWriter();
        out.println("<h1>Cookie has been set!</h1>");
        out.println("<p>Go to <a href='readcookie'>Read Cookie</a> to see it in action.</p>");
    }
}

using System;
using System.Collections.Generic;
using System.Linq;
using System.Web;
using System.Web.UI;
using System.Web.UI.WebControls;

using System.Configuration;
using System.Data.SqlClient;

namespace BookManagement
{
    public partial class _Default : Page
    {
        protected void Page_Load(object sender, EventArgs e)
        {
            if(!IsPostBack)
            {
                HttpCookie lastBookCookie = Request.Cookies["LastBook"];
                if(lastBookCookie != null)
                {
                    litLastBook.Text = lastBookCookie.Value;
                    pnlCookie.Visible = true;
                }
                
            }
        }

        protected void btnAddBook_Click(object sender, EventArgs e)
        {
            string title = txtAuthor.Text.Trim();
            string author = txtAuthor.Text.Trim();
            string genre = ddlGenre.SelectedValue;
            string yearStr = txtYear.Text.Trim();

            if(title=="" || author=="" || yearStr=="")
            {
                lblMsg.Text = "all fields are required";
                return;
            }

            int year;
            if(!int.TryParse(yearStr,out year))
            {
                lblMsg.Text="year must be a number";
                return;
            }

            string connStr = ConfigurationManager.ConnectionStrings["PracticeConn"].ConnectionString;
            using(SqlConnection conn=new SqlConnection(connStr) )
            {
                string query = "insert into Book (title,author,genre,yr) values (@Title,@Author,@Genre,@Year)";
                SqlCommand cmd = new SqlCommand(query, conn);
                
                cmd.Parameters.AddWithValue("Title", title);
                cmd.Parameters.AddWithValue("Author", author);
                cmd.Parameters.AddWithValue("@Genre", genre);
                cmd.Parameters.AddWithValue("@Year", year);

                conn.Open();
                int rows= cmd.ExecuteNonQuery();
                conn.Close();

                if (rows > 0) 
                {
                    lblMsg.Text = "book added successfully";
                    HttpCookie cookie = new HttpCookie("LastBook");
                    cookie.Value = title;
                    cookie.Expires=DateTime.Now.AddDays(7);

                    Response.Cookies.Add(cookie);

                    txtAuthor.Text = "";
                    txtTitle.Text = "";
                    txtYear.Text = "";

                }
                else
                {
                    lblMsg.Text = "insert failed";
                }
            }
        }
    }
}
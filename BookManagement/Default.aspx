<%@ Page Title="Home Page" Language="C#" AutoEventWireup="true" CodeBehind="Default.aspx.cs" Inherits="BookManagement._Default" %>

<!DOCTYPE html>

<html>
    <head runat="server">
       <title>Add Books</title>
    </head>
    <body>
        <form id="form1" runat="server">
            <h2>Add Book</h2>

            <asp:Panel ID="pnlCookie" runat="server" Visible="false">
                <div>
                    Last added book:
                    <asp:Literal ID="litLastBook" runat="server" />
                </div>
            </asp:Panel>

            <asp:Label ID="lblMsg" runat="server" />

            <div>
                <label>Title</label>
                <asp:TextBox ID="txtTitle" runat="server" placeholder="eg. Digital Design" />
            </div>

            <div>
               <label>Author</label>
               <asp:TextBox ID="txtAuthor" runat="server" placeholder="eg. Morris Mano" />
            </div>

            <div>
               <label>Genre</label>
               <asp:DropDownList ID="ddlGenre" runat="server">
                   <asp:ListItem Value="Fiction">Fiction</asp:ListItem>
                   <asp:ListItem Value="History">History</asp:ListItem>
                   <asp:ListItem Value="Technology">Technology</asp:ListItem>
               </asp:DropDownList>
            </div>

            <div>
               <label>Year</label>
               <asp:TextBox ID="txtYear" runat="server" placeholder="eg. 1999" />
            </div>

            <asp:Button ID="btnAddBook" runat="server" OnClick="btnAddBook_Click" Text="Add Book" />
            <br />
            <br />

            <asp:HyperLink NavigateUrl="ViewBooks.aspx" runat="server">View Books</asp:HyperLink>
            <asp:HyperLink NavigateUrl="Login.aspx" runat="server">Login</asp:HyperLink>

        </form>
    </body>
</html>
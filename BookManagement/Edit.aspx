<%@ Page Language="C#" AutoEventWireup="true" CodeBehind="Edit.aspx.cs" Inherits="BookManagement.Edit" %>

<!DOCTYPE html>

<html xmlns="http://www.w3.org/1999/xhtml">
<head runat="server">
    <title></title>
</head>
<body>
    <form id="form1" runat="server">
                   <h2>Edit Book</h2>
           <asp:HiddenField Id="hfBookId" runat="server" />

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
              <asp:TextBox ID="txtGenre" runat="server" placeholder="eg. Morris Mano" />
           </div>

           <div>
              <label>Year</label>
              <asp:TextBox ID="txtYear" runat="server" placeholder="eg. 1999" />
           </div>

           <asp:Button ID="btnUpdate" runat="server" OnClick="btnUpdate_Click" Text="Update Book" />
           <br />
           <br />

           <asp:HyperLink NavigateUrl="ViewBooks.aspx" runat="server">Cancel</asp:HyperLink>
    </form>
</body>
</html>

<?php
class Users extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("User_Model");

    }
    public function index()
    {
        $users = $this->User_Model->get_all("created_at DESC");
        $viewData = new stdClass();
        $viewData -> users = $users;
        $this->load->view("Users_v", $viewData);
    }

    public function save()
    {
        // echo "Kayıt Formu İşlemi <br>" ;

        // echo "<br>" . "Form name: " . $this->input->post("name") . "<br>";
        // echo "<br>" . "Form surname: " . $this->input->post("surname") . "<br>";
        // echo "<br>" . "Form email: " . $this->input->post("email") . "<br>";
        // echo "<br>" . "Form password: " . $this->input->post("password") . "<br>";

        /* Kütüphane Önyükleme İşlemi */
        $this->load->library("form_validation");

        /* Kurallar Yazılır */
        $this->form_validation->set_rules("name", "Kullanıcının İsmi", "required|trim");
        $this->form_validation->set_rules("surname", "Kullanıcının Soyismi", "required|trim");
        $this->form_validation->set_rules("email", "Kullanıcının E-Posta Adresi", "required|trim|valid_email|is_unique[users.email]");
        $this->form_validation->set_rules("password", "Kullanıcının Şifresi", "required|trim");
        $this->form_validation->set_rules("re-password", "Kullanıcının Şifre Tekrarı", "required|trim|matches[password]");  


        /* Hata Mesajları */

        $this->form_validation->set_message(
            array(
                "required"    => "<b>{field} </b> alanı doldurulmalıdır.",
                "valid_email" => "<b>{field} </b> geçerli bir email adresi değildir.",
                "is_unique"   => "<b>{field} </b> alanı daha önceden veri tabanında kayıtlıdır.",
                "matches"     => "<b>{field} </b> şifreler birbirleriyle uyuşmuyor."
            )
        );


        /* Validasyon İşlemi Kurallara Göre Çalıştırılır */
        $validation = $this->form_validation->run();

        if ($validation){
            echo "Validasyon başarılı, kayıt başlar...";

        $data = array(
            "name"        => $this->input->post("name"),
            "surname"     => $this->input->post("surname"),
            "email"       => $this->input->post("email"),
            "password"    => md5($this->input->post("password"))
        );

        $insert = $this->User_Model->add($data);

        if ($insert) {
            echo "Kayıt Başarılı";
        } else {
            echo "Kayıt Başarısız";
        }
        
        } else {

            $viewData = new stdClass();
            $viewData->formError = true;
            $this->load->view("Users_v", $viewData);
        }

    }


    public function getAll(){
        $users = $this->User_Model->get_all("created_at DESC");
        echo "<pre>";
        print_r($users);
        echo "<pre>";
    }


    public function get()
    {
        $user = $this->User_Model->get(
            array(
                "email"     => "pars@parskod.com",
                "is_active" => 1
            )
        );
        echo "<pre>";
        print_r($user);
        echo "<pre>";
    }

}

?>
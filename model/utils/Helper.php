<?php
class Helper{
    public static function get_url($url = '')
    {
        $uri = filter_input(INPUT_SERVER,'REQUEST_URI',FILTER_SANITIZE_STRING);
        
        return 'http://' . $_SERVER['HTTP_HOST'] . '/thu/'  . trim($url,'/');
    }
    public static function redirect($url)
    {
        header("Location: {$url}");
        exit();
    }

    public static function test_input($data){
        $data = trim($data);
        $data = stripcslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    public static function input_value($inputname,$filter = FILTER_DEFAULT){
        $value = filter_input(INPUT_POST, self::test_input($inputname),$filter);
        if ($value === null) {
            $value = filter_input(INPUT_GET, self::test_input($inputname), $filter);
        }
        return $value;
    }

    public static function is_submit($hidden){
        return (
            !empty(self::input_value('action')) &&
            self::input_value('action') === $hidden
        );    
    }
    public static function paging($link,$total_records,$current_page,$limit){
        $total_page = ceil($total_records/$limit);
        $current_page = ($current_page > $total_page) ? $total_page : 1;
         $start = ($current_page - 1) * $limit;
        $html = '<ul class="flex justify-center gap-2 mt-4">';
        if ($current_page > 1 && $total_page > 1) {
            $html .= '<li>
                        <a href="' . str_replace('{page}', $current_page - 1, $link) . '" 
                        class="px-3 py-1 bg-sky-500 text-white rounded-lg shadow-md hover:bg-sky-600 transition-all duration-300 ease-in-out">
                            Prev
                        </a>
                    </li>';
        }

        // Số trang
        for ($i = 1; $i <= $total_page; $i++) {
            if ($i == $current_page) {
                $html .= '<li>
                            <span class="px-3 py-1 bg-sky-600 text-white font-semibold rounded-lg shadow-inner scale-105 transition-transform duration-300 ease-in-out">'
                            . $i .
                            '</span>
                        </li>';
            } else {
                $html .= '<li>
                            <a href="' . str_replace('{page}', $i, $link) . '" 
                            class="px-3 py-1 bg-white border border-sky-300 text-sky-600 rounded-lg hover:bg-sky-500 hover:text-white transition-all duration-300 ease-in-out">
                                ' . $i . '
                            </a>
                        </li>';
            }
        }

        // Next
        if ($current_page < $total_page && $total_page > 1) {
            $html .= '<li>
                        <a href="' . str_replace('{page}', $current_page + 1, $link) . '" 
                        class="px-3 py-1 bg-sky-500 text-white rounded-lg shadow-md hover:bg-sky-600 transition-all duration-300 ease-in-out">
                            Next
                        </a>
                    </li>';
        }

        $html .= '</ul>';

        return [
            'start' => $start,
            'limit' => $limit,
            'html'  => $html
        ];
        }
}
?>
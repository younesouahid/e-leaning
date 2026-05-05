@props([
    'url',
    'color' => 'primary',
    'align' => 'center',
])
<table class="action" align="center" width="100%" cellpadding="0" cellspacing="0" role="presentation">
<tr>
    <td align="center">
        <table width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation">
            <tr>
                <td align="center">
                    <a href="{{ $url }}" style="background-color:#D689FF; border-radius:8px; color:#ffffff; display:inline-block; font-size:16px; line-height:50px; text-align:center; text-decoration:none; width:200px; font-weight:bold;">
                        {{ $slot }}
                    </a>
                </td>
            </tr>
        </table>
    </td>
</tr>
</table>


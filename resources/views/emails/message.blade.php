<h2 style="background-color: #D689FF; color: #fff; padding: 15px; border-radius: 6px 6px 0 0; text-align: center;">
    New Contact Message
</h2>

<div style="padding: 20px; font-family: Arial, sans-serif; color: #333; line-height: 1.6;">
    <p><strong style="color: #D689FF;">Name:</strong> {{ $data['name'] }}</p>
    <p><strong style="color: #D689FF;">Email:</strong> {{ $data['email'] }}</p>
    <p><strong style="color: #D689FF;">Subject:</strong> {{ $data['subject'] }}</p>
    <p><strong style="color: #D689FF;">Message:</strong></p>
    <p style="background-color: #f3e6ff; padding: 15px; border-radius: 6px; border-left: 4px solid #D689FF;">
        {{ $data['message'] }}
    </p>
</div>

<p style="text-align: center; color: #999; font-size: 12px; margin-top: 20px;">
    This message was sent from your contact form.
</p>

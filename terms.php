 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions Popup</title>
    <style>
        /* Popup Styles */
        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            display: flex;
        }

        .popup-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            position: relative;
            animation: popupAppear 0.3s ease-out;
        }

        @keyframes popupAppear {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .popup-header {
            border-bottom: 2px solid #007bff;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .popup-header h2 {
            color: #333;
            margin: 0;
            font-size: 24px;
        }

        .terms-content {
            max-height: 300px;
            overflow-y: auto;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 20px;
            background: #f9f9f9;
            line-height: 1.6;
        }

        .terms-content h3 {
            color: #007bff;
            margin-top: 20px;
            font-size: 18px;
        }

        .terms-content p {
            margin-bottom: 15px;
            color: #555;
        }

        .popup-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-top: 20px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: all 0.3s ease;
            min-width: 120px;
        }

        .btn-accept {
            background: #28a745;
            color: white;
        }

        .btn-accept:hover {
            background: #218838;
            transform: translateY(-2px);
        }

        .btn-accept:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
        }

        .btn-decline {
            background: #dc3545;
            color: white;
        }

        .btn-decline:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
            border: 1px solid #e9ecef;
        }

        .checkbox-container input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #007bff;
        }

        .checkbox-container label {
            font-weight: 500;
            color: #495057;
            cursor: pointer;
        }
 
 
 <!-- Terms & Conditions Popup -->
    <div class="popup-overlay" id="termsPopup">
        <div class="popup-content">
            <div class="popup-header">
                <h2>📋 Terms & Conditions Agreement</h2>
            </div>
            
            <form id="termsForm">
                <div class="terms-content">
                    <h3>1. Acceptance of Terms</h3>
                    <p>By accessing and using this website, you accept and agree to be bound by the terms and provision of this agreement. Your use of our services indicates your acceptance of these terms.</p>
                    
                    <h3>2. Use License</h3>
                    <p>Permission is granted to temporarily download one copy of the materials on the website for personal, non-commercial transitory viewing only. This is the grant of a license, not a transfer of title.</p>
                    
                    <h3>3. User Responsibilities</h3>
                    <p>You are responsible for maintaining the confidentiality of your account and password. You agree to accept responsibility for all activities that occur under your account or password.</p>
                    
                    <h3>4. Privacy Policy</h3>
                    <p>Your privacy is important to us. Our Privacy Policy explains how we collect, use, and protect your personal information. By using our services, you agree to the collection and use of information in accordance with this policy.</p>
                    
                    <h3>5. Limitations</h3>
                    <p>In no event shall we or our suppliers be liable for any damages arising out of the use or inability to use the materials on our website.</p>
                    
                    <h3>6. Content Changes</h3>
                    <p>We may update the content on this website at any time without notice. However, we make no commitment to update the materials.</p>
                    
                    <h3>7. Governing Law</h3>
                    <p>These terms and conditions are governed by and construed in accordance with the laws of your country, and you irrevocably submit to the exclusive jurisdiction of the courts in that location.</p>
                </div>
                
                <div class="checkbox-container">
                    <input type="checkbox" id="agreeCheckbox" name="agree_checkbox" required>
                    <label for="agreeCheckbox">I have read, understood, and agree to be bound by the Terms & Conditions</label>
                </div>
                
                <div class="popup-footer">
                    <button type="button" class="btn btn-decline" onclick="declineTerms()">
                        ❌ Decline
                    </button>
                    <button type="button" href="main.php" class="btn btn-accept" id="acceptBtn" disabled onclick="acceptTerms()">
                        ✅ Accept Terms
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Enable/disable accept button based on checkbox
        const checkbox = document.getElementById('agreeCheckbox');
        const acceptBtn = document.getElementById('acceptBtn');
        
        checkbox.addEventListener('change', function() {
            acceptBtn.disabled = !this.checked;
        });

        function acceptTerms() {
            if (checkbox.checked) {
                alert('Thank you for accepting our Terms & Conditions! You now have full access to our website.');
                hideTermsPopup();
                
                // In a real PHP application, you would submit a form here
                // or make an AJAX request to save the acceptance
            } else {
                alert('Please check the agreement checkbox before accepting.');
            }
        }

        function declineTerms() {
            const confirmDecline = confirm('Declining our Terms & Conditions will limit your access to certain features. Are you sure you want to decline?');
            if (confirmDecline) {
                alert('You have declined the Terms & Conditions. Some features may be unavailable.');
                hideTermsPopup();
            }
        }

        function hideTermsPopup() {
            document.getElementById('termsPopup').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function showTermsPopup() {
            document.getElementById('termsPopup').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            // Reset the form
            document.getElementById('termsForm').reset();
            acceptBtn.disabled = true;
        }

        // Close popup when clicking outside (optional)
        document.getElementById('termsPopup').addEventListener('click', function(e) {
            if (e.target === this) {
                // Uncomment the line below if you want to allow closing by clicking outside
                // hideTermsPopup();
            }
        });

        // Show popup when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // In a real scenario, you might check cookies/session first
            setTimeout(showTermsPopup, 1000);
        });
    </script>
</body>
</html>
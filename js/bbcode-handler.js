// bbCode handler
let bbCodeState = {
            0: false,  // B
            2: false,  // I
            4: false,  // U
            6: false,  // S
            12: false, // Spoiler
            14: false, // URL
            16: false, // Color
        };

        // Function to insert BBCode tags and toggle the state
        function bbstyle(bbnumber) {
            const textarea = document.getElementById('body');
            const currentTag = getBBTag(bbnumber);

            // Check if it's the opening or closing tag
            if (bbCodeState[bbnumber]) {
                // It's in the 'open' state, so insert closing tag
                insertTextToTextarea(textarea, currentTag.close);
            } else {
                // It's in the 'close' state, so insert opening tag
                insertTextToTextarea(textarea, currentTag.open);
            }

            // Toggle the state for next click
            bbCodeState[bbnumber] = !bbCodeState[bbnumber];
            
            if (bbnumber == -1) {
    const textarea = document.getElementById('body');
    
    // Loop through each BBCode and close the tags if they are open
    Object.keys(bbCodeState).forEach(function(key) {
        const bbKey = parseInt(key); // Convert key to integer
        if (bbCodeState[bbKey]) {
            const currentTag = getBBTag(bbKey);
            insertTextToTextarea(textarea, currentTag.close); // Insert the closing tag
            bbCodeState[bbKey] = false; // Update state to closed
        }
    });

    // After closing the tags, make sure the cursor position is correct
    textarea.focus();
}
        }

        // Function to insert text at the cursor position in the textarea
        function insertTextToTextarea(textarea, text) {
            const startPos = textarea.selectionStart;
            const endPos = textarea.selectionEnd;
            const currentText = textarea.value;
            const newText = currentText.slice(0, startPos) + text + currentText.slice(endPos);
            textarea.value = newText;

            // Move the cursor after the inserted tag
            textarea.selectionStart = textarea.selectionEnd = startPos + text.length;
            textarea.focus();
        }

        // Function to return the correct BBCode tag pair based on the bbnumber
        function getBBTag(bbnumber) {
            switch (bbnumber) {
                case 0: return { open: '[b]', close: '[/b]' }; // B
                case 2: return { open: '[i]', close: '[/i]' }; // I
                case 4: return { open: '[u]', close: '[/u]' }; // U
                case 6: return { open: '[s]', close: '[/s]' }; // S
                case 8: return { open: '[quote]', close: '[/quote]' }; // Quote
                case 10: return { open: '[code]', close: '[/code]' }; // Code
                case 12: return { open: '[spoiler]', close: '[/spoiler]' }; // Spoiler
                case 14: return { open: '[url]', close: '[/url]' }; // URL
                case 16: return { open: '[color=]', close: '[/color]' }; // Color
                case 18: return { open: '[size=]', close: '[/size]' }; // Size
                default: return { open: '', close: '' };
            }
        }

        // Function to handle color and size BBCode for selected text
        function bbfontstyle(bbopen, bbclose) {
            var txtarea = document.getElementById("body"); // Get the textarea with ID 'body'

            // Determine which tag is being added (color or size)
            if (bbopen.indexOf("[color=") !== -1) {
                // Handle color selection
                var color = bbopen.match(/\[color=(.*?)\]/)[1]; // Extract color
                var selectedText = getSelectedText(txtarea);
                if (selectedText) {
                    txtarea.value = txtarea.value.replace(selectedText, '[color=' + color + ']' + selectedText + '[/color]'); // Wrap selected text with color BBCode
                } else {
                    txtarea.value += bbopen + bbclose; // If no text selected, just append tags
                }
            }

            // After inserting or modifying the text, restore focus and caret position
            txtarea.focus();
        }

        // Helper function to get the selected text in the textarea
        function getSelectedText(txtarea) {
            var selectedText = '';
            if (txtarea.selectionStart || txtarea.selectionStart === 0) {
                var start = txtarea.selectionStart;
                var end = txtarea.selectionEnd;
                selectedText = txtarea.value.substring(start, end);
            } else if (document.selection) { // For older IE versions
                txtarea.focus();
                var selection = document.selection.createRange();
                selectedText = selection.text;
            }
            return selectedText;
        }
    function insertQuoteFromData(linkElement) {
    // Get the quote text and author from the link's data attributes
    var quoteText = linkElement.getAttribute('data-text');
    var author = linkElement.getAttribute('data-author');

    // Format the quote with BBCode
    var quoteBBCode = '[quote=' + author + ']' + quoteText + '[/quote]';

    // Get the textarea where the quote will be inserted
    var textarea = document.getElementById('body');
    
    // Insert the quote at the current cursor position in the textarea
    insertTextToTextarea(textarea, quoteBBCode);
}
function insertTextToTextarea(textarea, text) {
    const startPos = textarea.selectionStart;
    const endPos = textarea.selectionEnd;
    const currentText = textarea.value;
    const newText = currentText.slice(0, startPos) + text + currentText.slice(endPos);
    textarea.value = newText;

    // Move the cursor after the inserted text
    textarea.selectionStart = textarea.selectionEnd = startPos + text.length;
    textarea.focus();
}
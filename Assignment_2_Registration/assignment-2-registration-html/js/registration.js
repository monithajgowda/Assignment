$(document).ready(function(){
$('#phone').on('input',function(){this.value=this.value.replace(/\\D/g,'').slice(0,10);});
$('#address').on('input',function(){$('#count').text(this.value.length);});
$('#registration-form').on('submit',function(e){e.preventDefault();if(!this.checkValidity()){this.reportValidity();return;}if(!confirm('Do you want to submit the registration form?'))return;
const rows=[['Full Name',$('#full_name').val()],['USN',$('#usn').val()],['Email',$('#email').val()],['Phone',$('#phone').val()],['Date of Birth',$('#dob').val()],['Course',$('#course').val()],['Gender',$('input[name=gender]:checked').val()],['Address',$('#address').val()]];
$('#results').empty();rows.forEach(function(r){$('#results').append($('<tr>').append($('<th>').text(r[0]),$('<td>').text(r[1])));});
$('#form-panel').prop('hidden',true);$('#confirmation').prop('hidden',false);window.scrollTo(0,0);});
$('#edit').on('click',function(){$('#confirmation').prop('hidden',true);$('#form-panel').prop('hidden',false);});
$('#registration-form').on('reset',function(){setTimeout(function(){$('#count').text('0');},0);});
});
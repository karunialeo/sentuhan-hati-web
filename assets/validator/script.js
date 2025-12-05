$(document).ready(function(){


		$('#form1').validate({
	    rules: {
		txtnama: {
	        required: true,
	       required: true
	      },
			
	       txtnamapanggilan: {
	        required: true,
	       required: true
	      },
		  
		  txtjeniskelamin: {
	        required: true,
	       required: true
	      },
		  
		  txttgllahir: {
	       required: true,
	       required: true
	      },
		  
		  
		  
		  email: {
	        required: true,
	        email: true
	      },
		  
		 txtusername: {
	        minlength: 4,
	        required: true
	      },
		  
		  password: {
				required: true,
				minlength: 6
			},
			confirm_password: {
				required: true,
				minlength: 6,
				equalTo: "#password"
			},
		  
	      txtpassword: {
	        minlength: 6,
	        required: true
	      },
		  
		  txtcity: {
	        required: true,
	       required: true
	      }, 
		  
		  txtprovince: {
	        required: true,
	       required: true
	      },  
	     
		 txtcodephone: {
	        required: true,
	       required: true
	      },
		  
		  txtphonenumber: {
	        minlength: 10,
	       required: true
	      },
		  
		  txtfebc: {
	        required: true,
	       required: true
	      },
		  
		  txtpassportno: {
	       minlength: 5,
	       required: true
	      },
		   address: {
	      	minlength: 10,
	        required: true
	      },
		  
		   txtspouse: {
	       required: true,
	       required: true
	      },
		  
		   txtchild: {
	       required: true,
	       required: true
	      },
		  
		  txtspousename: {
	       required: true,
	       required: true
	      },
		  
		  txtpaspornumberspouse: {
	       minlength: 5,
	       required: true
	      },
		  
		  txtchildcount: {
	       required: true,
	       required: true
	      },
		  
		  txtchildname1: {
	       required: true,
	       required: true
	      },
		  
		  txtcheckin: {
	       required: true,
	       required: true
	      },
		  
		  txtcheckout: {
	       required: true,
	       required: true
	      },
		  
		  txtroom: {
	       required: true,
	       required: true
	      },
		  
		  txtRfrom: {
	       required: true,
	       required: true
	      },
		  
		  txtRto: {
	       required: true,
	       required: true
	      },
		  
		  txtarrivaltime: {
	       minlength: 7,
		   maxlength:8,
	       required: true
	      },
		  
		  txtDfrom: {
	       required: true,
	       required: true
	      },
		  
		  txtDto: {
	       required: true,
	       required: true
	      }, 
		  
		  txtDdate: {
	       minlength: 10,
		    maxlength:10,
	       required: true
	      },
		  
		  txtRdate: {
	       minlength: 10,
		    maxlength:10,
	       required: true
	      },
		  
		  txtDdepart: {
	       minlength: 5,
		   maxlength:5,
	       required: true
	      },
		  
		  txtDarrival: {
	       minlength: 5,
		   maxlength:5,
	       required: true
	      },
		  
		  txtRdepart: {
	       minlength: 5,
		   maxlength:5,
	       required: true
	      },
		  
		  txtRarrival: {
	       minlength: 5,
		   maxlength:5,
	       required: true
	      },
		  
		  txtDflightname: {
	       required: true,
	       required: true
	      },
		  
		  txtDflightno: {
	       required: true,
	       required: true
	      },
		  
		  txtRflightname: {
	       required: true,
	       required: true
	      },
		  
		  txtRflightno: {
	       required: true,
	       required: true
	      },
		  
		  txtnoinvoice: {
	       required: true,
	       required: true
	      },
		  
		   txtpaymentdate: {
	       maxlength: 10,
	       required: true
	      },
		  
		   txtpaymentamount: {
	       maxlength: 11,
		   minlength:5,
	       required: true
	      },
		  
		   txtpaymentmethod: {
	       required: true,
	       required: true
	      },
		  
		   txtfileconfirmation: {
	       required: true,
	       required: true
	      },
		  
		  txtshirt: {
	       required: true,
	       required: true
	      },
		 
		  
		  agree: "required"
		  
	    },
			highlight: function(element) {
				$(element).closest('.control-group').removeClass('success').addClass('error');
			},
			success: function(element) {
				element
				.text('OK!').addClass('valid')
				.closest('.control-group').removeClass('error').addClass('success');
			}
	  });

}); // end document.ready
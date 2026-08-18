function openModal(id){
  document.getElementById(id).classList.add("open")
}

function closeModal(id){
  document.getElementById(id).classList.remove("open")
}

document.querySelectorAll(".modal-overlay").forEach(function(m){
  m.addEventListener("click",function(e){
    if(e.target===m){
      closeModal(m.id)
    }
  })
})

function togglePayment(){
  var selected=document.querySelector('input[name="paymentType"]:checked')
  if(!selected){return}

  var type=selected.value

  document.getElementById("gcashFields").classList.toggle("hidden", type!=="GCash")
  document.getElementById("codFields").classList.toggle("hidden", type!=="Cash on Delivery")
}

function preparePaymentSubmission(){
  var selected=document.querySelector('input[name="paymentType"]:checked')
  if(!selected){return true}

  var type=selected.value
  var details=""

  if(type==="GCash"){
    var num=document.getElementById("gcashNumber").value.trim()
    var name=document.getElementById("gcashName").value.trim()

    if(num===""||name===""){
      showToast("Enter GCash number and account name.")
      return false
    }

    details=num+" ("+name+")"
  }
  else if(type==="Cash on Delivery"){
    details="Pay upon delivery"
  }

  document.getElementById("paymentMethodInput").value=type
  document.getElementById("paymentDetailsInput").value=details

  return true
}

function showToast(msg){
  var toast=document.getElementById("toast")
  document.getElementById("toast-msg").innerText=msg
  toast.classList.add("show")
  setTimeout(function(){
    toast.classList.remove("show")
  },2500)
}

document.addEventListener("DOMContentLoaded",function(){
  togglePayment()

  var paymentForm=document.getElementById("paymentForm")
  if(paymentForm){
    paymentForm.addEventListener("submit",function(e){
      if(!preparePaymentSubmission()){
        e.preventDefault()
      }
    })
  }
})
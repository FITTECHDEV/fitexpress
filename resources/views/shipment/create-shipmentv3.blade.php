<html lang="en">
   <head>
      <title>Multistep Form In VueJs</title>
      <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
      <script src="https://cdn.jsdelivr.net/npm/vue/dist/vue.js"></script>
   </head>
   <body>
      <h3 class="text-success" align="center">Multistep Form In VueJs</h3>
      <br>
      <div class="container" id="app">
         <div class="panel-group">
            <div class="panel panel-primary">
               <div class="panel-heading">Multistep Form In VueJs</div>
               <form class="form-horizontal" action="/action_page.php">
                  <fieldset v-if="step == 1">
                     <div class="panel-body">
                        <h4>Step 1: Create your account</h4>
                        <br>
                        <div class="form-group">
                           <label class="control-label col-sm-2" for="email">Email:</label>
                           <div class="col-sm-5">
                              <input type="email" class="form-control" v-model="email" name="email">
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="control-label col-sm-2" for="pwd">Password:</label>
                           <div class="col-sm-5">
                              <input type="password" class="form-control" class="btn btn-info" v-model="pwd" name="pwd">
                           </div>
                        </div>
                        <button @click.prevent="next()" class="btn btn-primary">Next</button>
                     </div>
                  </fieldset>
                  <fieldset v-if="step == 2">
                     <div class="panel-body">
                        <h4>Step 2: Personal Details</h4>
                        <br>
                        <div class="form-group">
                           <label class="control-label col-sm-2" for="fname">First Name:</label>
                           <div class="col-sm-5">
                              <input type="text" class="form-control" v-model="fname" name="fname">
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="control-label col-sm-2" for="lname">Last Name:</label>
                           <div class="col-sm-5">
                              <input type="text" class="form-control" v-model="lname" name="lname">
                           </div>
                        </div>
                        <button @click.prevent="prev()" class="btn btn-info">Previous</button>
                        <button @click.prevent="next()" class="btn btn-primary">Next</button>
                     </div>
                  </fieldset>
                  <fieldset v-if="step == 3">
                     <div class="panel-body">
                        <h4>Step 3: Contact Details</h4>
                        <br>
                        <div class="form-group">
                           <label class="control-label col-sm-2" for="mobno">Mobile Number:</label>
                           <div class="col-sm-5">
                              <input type="text" class="form-control" v-model="mobno" name="mobno">
                           </div>
                        </div>
                        <div class="form-group">
                           <label class="control-label col-sm-2" for="address">Address:</label>
                           <div class="col-sm-5">
                              <textarea  class="form-control" name="address" v-model="address"></textarea>
                           </div>
                        </div>
                        <button @click.prevent="prev()" class="btn btn-info">Previous</button>
                        <button @click.prevent="submit()" class="btn btn-success">Save</button>
                     </div>
                  </fieldset>
               </form>
            </div>
         </div>
      </div> <script >
        var app = new Vue({
          el: '#app',
          data: {
                step:1,
                email:'',
                pwd:'',
                fname:'',
                lname:'',
                mobno:'',
                address:'',
            },
        methods:{
            prev() {
                this.step--;
            },
            next() {
                this.step++;
            },
            submit() {
                alert('Form Is Submitted.');
            }
        }
         })
     </script>
   </body>
</html>

